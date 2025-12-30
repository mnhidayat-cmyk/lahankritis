# API Testing Script for Wilayah Sungai (Watershed) Endpoints
# Platform: Windows PowerShell
# Usage: powershell -ExecutionPolicy Bypass -File test-api-wilayah-sungai.ps1

$BASE_URL = "http://lahankritis.test/api/v1"
$TIMESTAMP = Get-Date -Format "yyyy-MM-dd HH:mm:ss"

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "API Testing - Wilayah Sungai (Watershed)" -ForegroundColor Cyan
Write-Host "Started: $TIMESTAMP" -ForegroundColor Yellow
Write-Host "Base URL: $BASE_URL" -ForegroundColor Yellow
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Function to test endpoint
function Test-Endpoint {
    param(
        [string]$Method,
        [string]$Endpoint,
        [string]$Description
    )
    
    $url = "$BASE_URL$Endpoint"
    
    Write-Host "Test: $Description" -ForegroundColor Yellow
    Write-Host "Method: $Method" -ForegroundColor White
    Write-Host "Endpoint: $Endpoint" -ForegroundColor White
    Write-Host "URL: $url" -ForegroundColor Cyan
    Write-Host ""
    
    try {
        if ($Method -eq "GET") {
            $response = Invoke-WebRequest -Uri $url -Method GET -Headers @{"Content-Type" = "application/json"} -UseBasicParsing
            $json = $response.Content | ConvertFrom-Json
            Write-Host ($json | ConvertTo-Json -Depth 10) -ForegroundColor Green
        }
    }
    catch {
        Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
        if ($_.Exception.Response) {
            $reader = New-Object System.IO.StreamReader($_.Exception.Response.GetResponseStream())
            $reader.BaseStream.Position = 0
            $body = $reader.ReadToEnd()
            Write-Host "Response Body: $body" -ForegroundColor Red
        }
    }
    
    Write-Host ""
    Write-Host "---" -ForegroundColor Gray
    Write-Host ""
}

# Test 1: Get all watersheds
Test-Endpoint -Method "GET" -Endpoint "/watersheds" -Description "Get all watersheds (metadata only)"

# Test 2: Get Brantas watershed (ws_id=2)
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/2" -Description "Get Brantas watershed with boundary data"

# Test 3: Get Brantas boundary only
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/2/boundary" -Description "Get Brantas boundary (GeoJSON only)"

# Test 4: Get all boundaries
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/all/boundaries" -Description "Get all watershed boundaries"

# Test 5: Get boundary info
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/2/boundary-info" -Description "Get boundary metadata (size, source, import date)"

# Test 6: Test non-existent watershed
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/999" -Description "Test error handling - non-existent watershed"

# Test 7: Test boundary for non-existent watershed  
Test-Endpoint -Method "GET" -Endpoint "/wilayah-sungai/999/boundary" -Description "Test error handling - boundary not found"

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Testing completed!" -ForegroundColor Green
Write-Host "==================================" -ForegroundColor Cyan
