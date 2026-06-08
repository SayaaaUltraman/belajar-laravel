# Dokumentasi API Inventory

## Register
POST /api/v1/register

### Body
{
  "name": "Faathir",
  "email": "faathir@mail.com",
  "password": "123456"
}

### Response
{
  "success": true,
  "message": "Success",
  "data": {
    "id": 1,
    "name": "Faathir",
    "email": "faathir@mail.com"
  }
}

---

## Login
POST /api/v1/login

### Body
{
  "email": "faathir@mail.com",
  "password": "123456"
}

### Response
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "token": "1|abc123xyz"
  }
}

---

## Get Items
GET /api/v1/items

### Header
Authorization: Bearer {token}

### Response
{
  "success": true,
  "message": "Berhasil mengambil data items",
  "data": []
}

---

## Create Item
POST /api/v1/items

### Header
Authorization: Bearer {token}

### Body
{
  "name": "Laptop",
  "qty": 5,
  "price": 10000000
}

### Response
{
  "success": true,
  "message": "Item berhasil ditambahkan",
  "data": {
    "id": 1,
    "name": "Laptop"
  }
}