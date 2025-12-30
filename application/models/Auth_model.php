<?php
class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login($username, $password, $remember_me = false)
    {
        $identifier = strtolower(trim($username));
        $password = trim($password);

        if($identifier === '' || $password === ''){
            return [
                'success' => false,
                'messages' => 'Username/Email atau password salah',
            ];
        }

        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        if($isEmail){
            $sql = "SELECT uuid, username, email, role_id, employee_id, password FROM users WHERE email = ? AND ROWNUM = 1";
            $user = $this->db->query($sql, [$identifier])->row();
        } else {
            $sql = "SELECT uuid, username, email, role_id, employee_id, password FROM users WHERE username = ? AND ROWNUM = 1";
            $user = $this->db->query($sql, [$identifier])->row();
        }

        if(!$user || !password_verify($password, $user->PASSWORD)){
            return [
                'success' => false,
                'messages' => 'Username/Email atau password salah',
            ];
        }

        $remember = null;
        $needsRehash = password_needs_rehash($user->PASSWORD, PASSWORD_DEFAULT);

        if($remember_me){
            $token  = bin2hex(random_bytes(32));
            $expiry = time() + (60 * 60 * 24 * 30);
            $remember = [
                'enabled' => true,
                'token' => $token,
                'expire' => $expiry,
            ];

            if($needsRehash){
                $sqlUpdate = "UPDATE users SET remember_me_token = ?, remember_me_expire = TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS'), password = ? WHERE uuid = ?";
                $this->db->query($sqlUpdate, [
                    hash('sha256', $token),
                    date('Y-m-d H:i:s', $expiry),
                    password_hash($password, PASSWORD_DEFAULT),
                    $user->UUID,
                ]);
            } else {
                $sqlUpdate = "UPDATE users SET remember_me_token = ?, remember_me_expire = TO_DATE(?, 'YYYY-MM-DD HH24:MI:SS') WHERE uuid = ?";
                $this->db->query($sqlUpdate, [
                    hash('sha256', $token),
                    date('Y-m-d H:i:s', $expiry),
                    $user->UUID,
                ]);
            }
        } else {
            if($needsRehash){
                $sqlUpdate = "UPDATE users SET password = ? WHERE uuid = ?";
                $this->db->query($sqlUpdate, [
                    password_hash($password, PASSWORD_DEFAULT),
                    $user->UUID,
                ]);
            }
        }

        // SET SESSION AND

        return [
            'success' => true,
            'messages' => 'Login success',
            'user' => [
                'uuid'      => $user->UUID,
                'employee_id' => $user->EMPLOYEE_ID,
                'username'  => $user->USERNAME,
                'email'     => $user->EMAIL,
                'role_id'   => $user->ROLE_ID,
            ],
            'remember_me' => $remember,
        ];
    }
    
    public function logout($uuid)
    {
        // delete remember_me_token, remember_me_expire
        $sqlUpdate = "UPDATE users SET remember_me_token = NULL, remember_me_expire = NULL WHERE uuid = ?";
        $this->db->query($sqlUpdate, [$uuid]);

        // insert logout history
    }
}
