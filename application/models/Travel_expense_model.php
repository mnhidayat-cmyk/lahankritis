<?php
class Travel_expense_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model');
        $this->load->model('Provinces_model');
        $this->load->model('Transport_model');
        $this->load->helper('document_number_helper');
    }

    protected $table = 'TRAVEL_EXPENSE_CLAIM_ITEMS';

    // ====================================
    // generate transportation expense item
    // ====================================
    function generate_transport($travel_request_destination_id, $created_by)
    {
        // get travel request destination details
        $this->db->select('TRAVEL_REQUEST_DESTINATIONS.*, TRAVEL_REQUESTS.EMPLOYEE_ID');
        $this->db->from('TRAVEL_REQUEST_DESTINATIONS');
        $this->db->join('TRAVEL_REQUESTS', 'TRAVEL_REQUEST_DESTINATIONS.TRAVEL_REQUEST_ID = TRAVEL_REQUESTS.ID');
        $this->db->where('TRAVEL_REQUEST_DESTINATIONS.ID', $travel_request_destination_id);
        $destination = $this->db->get()->row();

        if (!$destination) {
            throw new Exception('Travel request destination tidak ditemukan');
        }

        // Get employee group id by querying EMPLOYEES and POSITIONS tables
        $employee = $this->db->query("SELECT P.GROUP_ID FROM EMPLOYEES E LEFT JOIN POSITIONS P ON E.POSITION_ID = P.ID WHERE E.REF_ID = " . $this->db->escape($destination->EMPLOYEE_ID))->row();
        if (!$employee || !$employee->GROUP_ID) {
            throw new Exception('Employee group id tidak ditemukan');
        }
        $group_id = $employee->GROUP_ID;

        // Get transport type info
        $transport_type = $this->db->query("SELECT ID FROM TRANSPORT_TYPES WHERE ID = " . $this->db->escape($destination->TRANSPORT_TYPE_ID))->row();
        if (!$transport_type) {
            throw new Exception('Transport type tidak ditemukan');
        }

        $departure_city = $this->Provinces_model->get_city('code', $destination->DEPARTURE_CITY_CODE);
        $arrival_city = $this->Provinces_model->get_city('code', $destination->ARRIVAL_CITY_CODE);

        // Check if transport type is "dinas" (id 21)
        $is_dinas = ($destination->TRANSPORT_TYPE_ID == 21);

        // get transport rate using proper escaping (only if not dinas)
        if (!$is_dinas) {
            $transport_amount = $this->get_transport_amount($destination->TRANSPORT_TYPE_ID, $group_id, $destination->DEPARTURE_CITY_CODE, $destination->ARRIVAL_CITY_CODE);

            if (!$transport_amount) {
                throw new Exception('Transport rate tidak ditemukan untuk kombinasi yang dipilih');
            }
        } else {
            // Create empty object for dinas transport
            $transport_amount = (object)[
                'FIXED_AMOUNT' => 0,
                'MAXIMUM_AMOUNT' => 0,
                'ID' => 0
            ];
        }

        // Check apakah sudah ada expense untuk destination ini
        $check_existing = $this->db->query("SELECT ID FROM " . $this->table . " 
                                            WHERE TRAVEL_REQUEST_ID = " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . "
                                            AND EXPENSE_CATEGORY = " . $this->db->escape('TRANSPORTATION') . "
                                            AND RATE_SOURCE_ID = " . $this->db->escape($transport_amount->ID))->row();

        // Jika sudah ada, return ID yang sudah ada
        if ($check_existing) {
            return $check_existing->ID;
        }

        // Format datetime untuk Oracle 19c dengan TO_TIMESTAMP
        $current_timestamp = new DateTime('now');
        $timestamp_formatted = $current_timestamp->format('Y-m-d H:i:s');

        $transport_name = $this->Transport_model->get_transport_type_name($destination->TRANSPORT_TYPE_ID);

        // Set claimed and max amount to 0 for dinas transport
        $claimed_amount = $is_dinas ? 0 : (is_numeric($transport_amount->FIXED_AMOUNT) ? $transport_amount->FIXED_AMOUNT * 30 / 100 : 0);
        $max_amount = $is_dinas ? 0 : (is_numeric($transport_amount->MAXIMUM_AMOUNT) ? $transport_amount->MAXIMUM_AMOUNT : 0);

        // Insert dengan raw query untuk handle sequence dan TO_TIMESTAMP
        $sql = "INSERT INTO " . $this->table . " (
                    ID, TRAVEL_REQUEST_ID, EXPENSE_CATEGORY, QTY, UNIT_RATE, DESCRIPTION, NOTES,
                    CLAIMED_AMOUNT, MAX_ALLOWED_AMOUNT, APPROVED_AMOUNT, RATE_SOURCE_ID,
                    CREATED_BY, CREATED_AT, UPDATED_AT
                ) VALUES (
                    SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.NEXTVAL,
                    " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . ",
                    " . $this->db->escape('TRANSPORTATION') . ",
                    1,
                    " . $this->db->escape('Orang') . ",
                    " . $this->db->escape('Transportasi ' . $transport_name . ' : ' . $departure_city->NAME . ' - ' . $arrival_city->NAME) . ",
                    " . $this->db->escape('Dibuat otomatis') . ",
                    " . $claimed_amount . ",
                    " . $max_amount . ",
                    " . $claimed_amount . ",
                    " . (is_numeric($transport_amount->ID) ? $transport_amount->ID : 0) . ",
                    " . $this->db->escape($created_by) . ",
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS'),
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS')
                )";

        $this->db->query($sql);
        return $this->db->query("SELECT SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.CURRVAL AS ID FROM DUAL")->row()->ID;
    }

    function get_transport_amount($transportation_type_id, $group_id, $departure_city_code, $arrival_city_code)
    {
        $sql = "SELECT ID, FIXED_AMOUNT, MAXIMUM_AMOUNT FROM TRANSPORT_RATE_LIMITS 
                WHERE TRANSPORT_TYPE_ID = " . $this->db->escape($transportation_type_id) . " 
                AND GROUP_ID = " . $this->db->escape($group_id);
        $query = $this->db->query($sql);
        return $query->row();
    }

    // generate accommodation expense item
    function generate_accommodation($travel_request_destination_id, $created_by)
    {
        // get travel request destination details
        $this->db->select('TRAVEL_REQUEST_DESTINATIONS.*, TRAVEL_REQUESTS.EMPLOYEE_ID');
        $this->db->from('TRAVEL_REQUEST_DESTINATIONS');
        $this->db->join('TRAVEL_REQUESTS', 'TRAVEL_REQUEST_DESTINATIONS.TRAVEL_REQUEST_ID = TRAVEL_REQUESTS.ID');
        $this->db->where('TRAVEL_REQUEST_DESTINATIONS.ID', $travel_request_destination_id);
        $destination = $this->db->get()->row();

        if (!$destination) {
            throw new Exception('Travel request destination tidak ditemukan');
        }

        // Get employee group id by querying EMPLOYEES and POSITIONS tables
        $employee = $this->db->query("SELECT P.GROUP_ID FROM EMPLOYEES E LEFT JOIN POSITIONS P ON E.POSITION_ID = P.ID WHERE E.REF_ID = " . $this->db->escape($destination->EMPLOYEE_ID))->row();
        if (!$employee || !$employee->GROUP_ID) {
            throw new Exception('Employee group id tidak ditemukan');
        }
        $group_id = $employee->GROUP_ID;

        // hitung jumlah malam (return_date - departure_date)
        $departure_date = new DateTime($destination->DEPARTURE_DATE);
        $return_date = new DateTime($destination->RETURN_DATE);
        $departure_city = $this->Provinces_model->get_city('code', $destination->DEPARTURE_CITY_CODE);
        $arrival_city = $this->Provinces_model->get_city('code', $destination->ARRIVAL_CITY_CODE);
        $nights = $return_date->diff($departure_date)->days;

        // jika hanya sehari, masih ada 1 malam menginap
        if ($nights == 0) {
            $nights = 1;
        }

        // get accommodation rate
        $accommodation_amount = $this->get_accommodation_amount($group_id);

        if (!$accommodation_amount) {
            throw new Exception('Accommodation rate tidak ditemukan untuk group yang dipilih');
        }

        // Check apakah sudah ada expense untuk destination ini
        $check_existing = $this->db->query("SELECT ID FROM " . $this->table . " 
                                            WHERE TRAVEL_REQUEST_ID = " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . "
                                            AND EXPENSE_CATEGORY = " . $this->db->escape('ACCOMMODATION') . "
                                            AND RATE_SOURCE_ID = " . $this->db->escape($accommodation_amount->ID))->row();

        // Jika sudah ada, return ID yang sudah ada
        if ($check_existing) {
            return $check_existing->ID;
        }

        // Format datetime untuk Oracle 19c
        $current_timestamp = new DateTime('now');
        $timestamp_formatted = $current_timestamp->format('Y-m-d H:i:s');

        // Calculate total amount
        $claimed_amount = $accommodation_amount->MINIMUM_AMOUNT * $nights * 30 / 100;
        $max_amount = $accommodation_amount->MAXIMUM_AMOUNT * $nights;

        // Insert dengan raw query
        $sql = "INSERT INTO " . $this->table . " (
                    ID, TRAVEL_REQUEST_ID, EXPENSE_CATEGORY, QTY, UNIT_RATE, DESCRIPTION, NOTES,
                    CLAIMED_AMOUNT, MAX_ALLOWED_AMOUNT, APPROVED_AMOUNT, RATE_SOURCE_ID,
                    CREATED_BY, CREATED_AT, UPDATED_AT
                ) VALUES (
                    SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.NEXTVAL,
                    " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . ",
                    " . $this->db->escape('ACCOMMODATION') . ",
                    " . $nights . ",
                    " . $this->db->escape('Nights') . ",
                    " . $this->db->escape('Akomodasi untuk ' . $nights . ' malam di ' . $arrival_city->NAME) . ",
                    " . $this->db->escape('Dibuat otomatis') . ",
                    " . $claimed_amount . ",
                    " . $max_amount . ",
                    " . $claimed_amount . ",
                    " . (is_numeric($accommodation_amount->ID) ? $accommodation_amount->ID : 0) . ",
                    " . $this->db->escape($created_by) . ",
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS'),
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS')
                )";

        $this->db->query($sql);
        return $this->db->query("SELECT SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.CURRVAL AS ID FROM DUAL")->row()->ID;
    }

    function get_accommodation_amount($group_id)
    {
        $query = $this->db->query('SELECT ID, MINIMUM_AMOUNT, MAXIMUM_AMOUNT FROM ACCOMMODATION_LIMITS WHERE GROUP_ID = ' . $this->db->escape($group_id));
        return $query->row();
    }

    // generate daily allowance expense item
    function generate_daily_allowance($travel_request_destination_id, $created_by)
    {
        // get travel request destination details
        $this->db->select('TRAVEL_REQUEST_DESTINATIONS.*, TRAVEL_REQUESTS.EMPLOYEE_ID, TRAVEL_REQUESTS.TRAVEL_TYPE');
        $this->db->from('TRAVEL_REQUEST_DESTINATIONS');
        $this->db->join('TRAVEL_REQUESTS', 'TRAVEL_REQUEST_DESTINATIONS.TRAVEL_REQUEST_ID = TRAVEL_REQUESTS.ID');
        $this->db->where('TRAVEL_REQUEST_DESTINATIONS.ID', $travel_request_destination_id);
        $destination = $this->db->get()->row();

        if (!$destination) {
            throw new Exception('Travel request destination tidak ditemukan');
        }

        // Get employee group id by querying EMPLOYEES and POSITIONS tables
        $employee = $this->db->query("SELECT P.GROUP_ID FROM EMPLOYEES E LEFT JOIN POSITIONS P ON E.POSITION_ID = P.ID WHERE E.REF_ID = " . $this->db->escape($destination->EMPLOYEE_ID))->row();
        if (!$employee || !$employee->GROUP_ID) {
            throw new Exception('Employee group id tidak ditemukan');
        }
        $group_id = $employee->GROUP_ID;

        // Get province info by querying PROVINCES table
        $province = $this->db->query("SELECT ID, NAME FROM PROVINCES WHERE CODE = " . $this->db->escape($destination->ARRIVAL_CITY_CODE))->row();

        // If not found, use default values with 0 and code
        if (!$province) {
            $province_id = 0;
            $province_name = $destination->ARRIVAL_CITY_CODE; // Use code if province not found
        } else {
            $province_id = $province->ID;
            $province_name = $province->NAME;
        }

        // hitung jumlah hari (return_date - departure_date)
        $departure_date = new DateTime($destination->DEPARTURE_DATE);
        $return_date = new DateTime($destination->RETURN_DATE);
        $departure_city = $this->Provinces_model->get_city('code', $destination->DEPARTURE_CITY_CODE);
        $arrival_city = $this->Provinces_model->get_city('code', $destination->ARRIVAL_CITY_CODE);
        $days = $return_date->diff($departure_date)->days + 1; // +1 untuk include hari pertama

        // get daily allowance rate using proper escaping
        $daily_allowance = $this->get_daily_allowance_amount($group_id, $province_id, $destination->TRAVEL_TYPE);

        // Calculate total amount - jika daily_allowance tidak ditemukan, claimed_amount = 0
        if ($daily_allowance) {
            $claimed_amount = $daily_allowance->DAILY_AMOUNT * $days;
            $rate_source_id = $daily_allowance->ID;
        } else {
            $claimed_amount = 0;
            $rate_source_id = 0;
        }

        // Check apakah sudah ada expense untuk destination ini
        if ($daily_allowance) {
            $check_existing = $this->db->query("SELECT ID FROM " . $this->table . " 
                                                WHERE TRAVEL_REQUEST_ID = " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . "
                                                AND EXPENSE_CATEGORY = " . $this->db->escape('DAILY_RATES') . "
                                                AND RATE_SOURCE_ID = " . $this->db->escape($daily_allowance->ID))->row();

            // Jika sudah ada, return ID yang sudah ada
            if ($check_existing) {
                return $check_existing->ID;
            }
        }

        // Format datetime untuk Oracle 19c
        $current_timestamp = new DateTime('now');
        $timestamp_formatted = $current_timestamp->format('Y-m-d H:i:s');

        // Insert dengan raw query
        $sql = "INSERT INTO " . $this->table . " (
                    ID, TRAVEL_REQUEST_ID, EXPENSE_CATEGORY, QTY, UNIT_RATE, DESCRIPTION, NOTES,
                    CLAIMED_AMOUNT, MAX_ALLOWED_AMOUNT, APPROVED_AMOUNT, RATE_SOURCE_ID,
                    CREATED_BY, CREATED_AT, UPDATED_AT
                ) VALUES (
                    SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.NEXTVAL,
                    " . $this->db->escape($destination->TRAVEL_REQUEST_ID) . ",
                    " . $this->db->escape('DAILY_RATES') . ",
                    " . $days . ",
                    " . $this->db->escape('Hari') . ",
                    " . $this->db->escape('Uang Harian untuk ' . $days . ' hari di  ' . $arrival_city->NAME) . ",
                    " . $this->db->escape('Dibuat otomatis') . ",
                    " . $claimed_amount . ",
                    " . $claimed_amount . ",
                    " . $claimed_amount . ",
                    " . (is_numeric($rate_source_id) ? $rate_source_id : 0) . ",
                    " . $this->db->escape($created_by) . ",
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS'),
                    TO_TIMESTAMP(" . $this->db->escape($timestamp_formatted) . ", 'YYYY-MM-DD HH24:MI:SS')
                )";

        $this->db->query($sql);
        return $this->db->query("SELECT SEQ_TRAVEL_EXPENSE_CLAIM_ITEM_ID.CURRVAL AS ID FROM DUAL")->row()->ID;
    }

    function get_daily_allowance_amount($group_id, $province_id, $travel_type)
    {
        $query = $this->db->query("SELECT ID, DAILY_AMOUNT FROM DAILY_RATES 
                                   WHERE GROUP_ID = " . $this->db->escape($group_id) . " 
                                   AND PROVINCE_ID = " . $this->db->escape($province_id) . " 
                                   AND TRIP_CATEGORY = " . $this->db->escape($travel_type));
        return $query->row();
    }

    // function to get expense claim items by travel request ID
    function get_expense_claim_items($travel_request_id)
    {
        $this->db->where('TRAVEL_REQUEST_ID', $travel_request_id);
        $query = $this->db->get($this->table);
        return $query->result();
    }
}
