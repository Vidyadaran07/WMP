# API Documentation - WMP Creative Agency

## Base URL
```
http://your-domain.com/api
```

## Authentication

All protected endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:

```
Authorization: Bearer {token}
```

---

## Public Endpoints

### Register User
```
POST /api/register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+1234567890"
}
```

**Response:**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user"
        },
        "token": "1|xxxxxxxxxxxx"
    }
}
```

### Login
```
POST /api/login
```

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "2|xxxxxxxxxxxx"
    }
}
```

---

## Protected Endpoints (Require Authentication)

### Auth

#### Get Current User
```
GET /api/me
```

#### Logout
```
POST /api/logout
```

---

### Dashboard

#### Get Dashboard Data
```
GET /api/dashboard
```

**Response:**
```json
{
    "success": true,
    "data": {
        "stats": {
            "total_projects": 5,
            "active_projects": 3,
            "pending_bills": 2,
            "unpaid_amount": 50000.00,
            "open_tickets": 1,
            "unread_messages": 3,
            "unread_notifications": 5
        },
        "recent_projects": [...],
        "recent_quotations": [...],
        "recent_bills": [...],
        "recent_notifications": [...]
    }
}
```

---

### Projects

#### List Projects
```
GET /api/projects
```

**Query Parameters:**
- `status` - Filter by status (optional)
- `search` - Search by title (optional)
- `page` - Page number (optional)

#### Get Project Details
```
GET /api/projects/{id}
```

---

### Quotations

#### List Quotations
```
GET /api/quotations
```

**Query Parameters:**
- `status` - Filter by status (optional)

#### Get Quotation Details
```
GET /api/quotations/{id}
```

#### Accept Quotation
```
POST /api/quotations/{id}/accept
```

#### Reject Quotation
```
POST /api/quotations/{id}/reject
```

---

### Bills

#### List Bills
```
GET /api/bills
```

**Query Parameters:**
- `status` - Filter by status (optional)

#### Get Bill Details
```
GET /api/bills/{id}
```

**Response includes:**
- Bill details
- Payments history
- Remaining amount
- Is paid status

---

### Notifications

#### List Notifications
```
GET /api/notifications
```

**Query Parameters:**
- `type` - Filter by type (message, bill, quotation, etc.)
- `read` - Filter by read status (true/false)
- `page` - Page number

#### Get Unread Count
```
GET /api/notifications/unread-count
```

#### Mark Notification as Read
```
POST /api/notifications/{id}/read
```

#### Mark All as Read
```
POST /api/notifications/read-all
```

#### Delete Notification
```
DELETE /api/notifications/{id}
```

---

## Error Responses

All error responses follow this format:

```json
{
    "success": false,
    "message": "Error message here"
}
```

**Status Codes:**
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

## Example Usage (cURL)

```bash
# Login
curl -X POST http://your-domain.com/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password123"}'

# Get Dashboard (with token)
curl -X GET http://your-domain.com/api/dashboard \
  -H "Authorization: Bearer {token}"

# Get Projects
curl -X GET http://your-domain.com/api/projects \
  -H "Authorization: Bearer {token}"

# Accept Quotation
curl -X POST http://your-domain.com/api/quotations/1/accept \
  -H "Authorization: Bearer {token}"
```

---

## Notes

1. All dates are returned in ISO 8601 format
2. Pagination uses Laravel's default pagination format
3. All monetary values are in the base currency (default: INR/₹)
4. Token expires after 24 hours of inactivity (configurable in `config/sanctum.php`)

