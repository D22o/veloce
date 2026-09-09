# Veloce Backend Service

An MVC-structured PHP backend supporting authentication, user profile management, role-based controls, and identity verification processes.

---

## Technical Stack & Dependencies

* **Language:** PHP 8.x
* **Database:** MySQL / MariaDB (via PDO)
* **Architecture:** Custom MVC Framework
* **Environment:** Compatible with Apache / XAMPP environments

---

## Directory & Namespace Structure

```text
Backend/
├── Config/
│   └── Database.php         # PDO connection abstraction
└── Models/
    └── UserModel.php        # User entity & verification operations

```

---

## Core Database Schema

### `users`

| Column | Type | Attributes | Description |
| --- | --- | --- | --- |
| `user_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| `user_name` | VARCHAR | NOT NULL | User's full name / handle |
| `user_email` | VARCHAR | UNIQUE, NOT NULL | Primary authentication email |
| `user_pass` | VARCHAR | NOT NULL | Hashed password string |
| `user_role` | VARCHAR | DEFAULT 'user' | Access control level |
| `phone` | VARCHAR | NULLABLE | Contact telephone number |

### `user_verifications`

| Column | Type | Attributes | Description |
| --- | --- | --- | --- |
| `verification_id` | INT | PRIMARY KEY, AUTO_INCREMENT | Record identifier |
| `user_id` | INT | FOREIGN KEY (`users.user_id`) | Associated user |
| `document_type` | VARCHAR | NULLABLE | Type of ID submitted |
| `document_number` | VARCHAR | NULLABLE | ID registration number |
| `file_path` | VARCHAR | NULLABLE | Path to uploaded document |
| `status` | ENUM | 'pending', 'approved', 'rejected' | Verification state |
| `rejection_reason` | TEXT | NULLABLE | Notes if status is rejected |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Submission timestamp |

---

## Models & API Reference (`UserModel`)

### User Management Methods

#### `findUserById(int $userId)`

Retrieves basic profile information and role data for a specific user ID.

* **Returns:** `array|false`

#### `findUserByEmail(string $userEmail)`

Fetches full user account details matching an email address for authentication checks.

* **Returns:** `array|false`

#### `createUser(array $data)`

Registers a new user record.

* **Parameters:** `$data = ['username' => string, 'email' => string, 'password' => string]`
* **Returns:** `int|false` (Inserted User ID on success)

#### `updateUserProfile(int $userId, array $data)`

Updates configurable personal details (full name and phone number).

* **Parameters:** `$data = ['fullname' => string, 'phone_number' => string]`
* **Returns:** `bool`

#### `updateUserPassword(string $userEmail, string $newPassword)`

Updates the password hash associated with the target email account.

* **Returns:** `bool`

---

### Verification Methods

#### `createUserVerificationProfile(int $userId)`

Initializes an empty verification record for new registrations.

* **Returns:** `bool`

#### `updateUserVerificationRecord(int $userId, array $data)`

Updates a pending verification submission with uploaded document details and resets rejection reasons.

* **Parameters:** `$data = ['doc_type' => string, 'doc_num' => string, 'file_path' => string]`
* **Returns:** `bool`

#### `getUserVerificationStatus(int $userId)`

Gets the latest verification status string (`pending`, `approved`, `rejected`).

* **Returns:** `string|null`

#### `getUserVerificationDetails(int $userId)`

Retrieves current verification details, including `status` and `rejection_reason`.

* **Returns:** `array|null`

#### `getLatestUserVerificationDetails(int $userId)`

Alias for `getUserVerificationDetails()` to support legacy/view bindings.

* **Returns:** `array|null`

---

### Admin & Operations Methods

#### `getPendingVerificationRequest()`

Fetches all pending verification submissions paired with applicant details (`user_name`, `user_email`).

* **Returns:** `array`

#### `updateUserVerificationStatus(int $userId, string $status, ?string $reason = null)`

Updates verification status and records an optional rejection message.

* **Parameters:**
* `$status`: `'approved'` | `'rejected'` | `'pending'`
* `$reason`: Optional explanation string for rejections


* **Returns:** `bool`

#### `deleteUserById(int $userId)`

Removes a user record from the database.

* **Returns:** `bool`