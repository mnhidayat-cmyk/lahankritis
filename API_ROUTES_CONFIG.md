# API Routes Configuration

# Add these routes to config/routes.php

## Watershed API Routes

```php
// API v1 - Watershed (Wilayah Sungai)
$route['api/v1/watersheds'] = 'api/watersheds_list';
$route['api/v1/wilayah-sungai/all/boundaries'] = 'api/wilayah_sungai_all_boundaries';
$route['api/v1/wilayah-sungai/(:num)/boundary-info'] = 'api/wilayah_sungai_boundary_info/$1';
$route['api/v1/wilayah-sungai/(:num)/boundary'] = 'api/wilayah_sungai_boundary/$1';
$route['api/v1/wilayah-sungai/(:num)'] = 'api/wilayah_sungai/$1';
```

## Routes.php Location

File path: `d:\laragon\www\lahankritis\application\config\routes.php`

## Installation Steps

1. Open `application/config/routes.php`
2. Find the section with API routes (look for `$route['api/v1/...']`)
3. Add the watershed routes above (place before the 404 override)
4. Save the file

## Route Mapping Reference

| HTTP Method | URL                                         | Controller Method                    |
| ----------- | ------------------------------------------- | ------------------------------------ |
| GET         | /api/v1/watersheds                          | Api::watersheds_list()               |
| GET         | /api/v1/wilayah-sungai/:ws_id               | Api::wilayah_sungai()                |
| GET         | /api/v1/wilayah-sungai/:ws_id/boundary      | Api::wilayah_sungai_boundary()       |
| GET         | /api/v1/wilayah-sungai/all/boundaries       | Api::wilayah_sungai_all_boundaries() |
| GET         | /api/v1/wilayah-sungai/:ws_id/boundary-info | Api::wilayah_sungai_boundary_info()  |

## Testing Routes

### Using cURL

```bash
# Test 1: Get all watersheds
curl -X GET "http://lahankritis.test/api/v1/watersheds"

# Test 2: Get Brantas watershed (ws_id=2)
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2"

# Test 3: Get Brantas boundary only
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary"

# Test 4: Get all boundaries
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/all/boundaries"

# Test 5: Get boundary info
curl -X GET "http://lahankritis.test/api/v1/wilayah-sungai/2/boundary-info"
```

### Using Postman/Thunder Client

1. **Method**: GET
2. **URL**: `http://lahankritis.test/api/v1/wilayah-sungai/2`
3. **Headers**:
   - `Content-Type: application/json`
4. **Send** and check response

## Notes

- Routes must be added in order of specificity (more specific routes first)
- The order matters: put `wilayah-sungai/all/boundaries` before `wilayah-sungai/(:num)`
- All routes return JSON response
- CORS headers are automatically added by the controller
