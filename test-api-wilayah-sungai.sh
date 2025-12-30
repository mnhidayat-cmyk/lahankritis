#!/bin/bash
# API Testing Script for Wilayah Sungai (Watershed) Endpoints
# Usage: bash test-api-wilayah-sungai.sh

BASE_URL="http://lahankritis.test/api/v1"
TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')

echo "=================================="
echo "API Testing - Wilayah Sungai"
echo "Started: $TIMESTAMP"
echo "Base URL: $BASE_URL"
echo "=================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to test endpoint
test_endpoint() {
    local method=$1
    local endpoint=$2
    local description=$3
    
    echo -e "${YELLOW}Test:${NC} $description"
    echo -e "Method: $method"
    echo -e "Endpoint: $endpoint"
    echo -e "URL: $BASE_URL$endpoint\n"
    
    if [ "$method" = "GET" ]; then
        curl -s -X GET "$BASE_URL$endpoint" | jq '.' || echo "Error: Invalid JSON response"
    fi
    
    echo ""
    echo "---"
    echo ""
}

# Test 1: Get all watersheds
test_endpoint "GET" "/watersheds" "Get all watersheds (metadata only)"

# Test 2: Get Brantas watershed (ws_id=2)
test_endpoint "GET" "/wilayah-sungai/2" "Get Brantas watershed with boundary data"

# Test 3: Get Brantas boundary only
test_endpoint "GET" "/wilayah-sungai/2/boundary" "Get Brantas boundary (GeoJSON only)"

# Test 4: Get all boundaries
test_endpoint "GET" "/wilayah-sungai/all/boundaries" "Get all watershed boundaries"

# Test 5: Get boundary info
test_endpoint "GET" "/wilayah-sungai/2/boundary-info" "Get boundary metadata (size, source, import date)"

# Test 6: Test non-existent watershed
test_endpoint "GET" "/wilayah-sungai/999" "Test error handling - non-existent watershed"

# Test 7: Test boundary for non-existent watershed
test_endpoint "GET" "/wilayah-sungai/999/boundary" "Test error handling - boundary not found"

echo "=================================="
echo "Testing completed!"
echo "=================================="
