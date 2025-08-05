# 🏨 EVENTEASE - Class Diagram

## Event Management System

```mermaid
classDiagram
    class User {
        +id: bigint
        +name: string
        +email: string
        +password: string
        +email_verified_at: timestamp
        +guest_phone: string
        +is_admin: boolean
        +remember_token: string
        +created_at: timestamp
        +updated_at: timestamp
        +getAuthPassword()
        +getEmailForPasswordReset()
        +sendPasswordResetNotification()
    }

    class Guest {
        +id: bigint
        +name: string
        +email: string
        +guest_phone: string
        +company: string
        +address: text
        +notes: text
        +user_id: bigint
        +created_at: timestamp
        +updated_at: timestamp
        +reservations()
        +user()
    }

    class Reservation {
        +id: bigint
        +guest_id: bigint
        +event_id: bigint
        +room_id: bigint
        +reservation_date: datetime
        +arrival_date: datetime
        +departure_date: datetime
        +total_attendance: integer
        +price_per_pax: decimal
        +total_amount: decimal
        +paid_amount: decimal
        +company: string
        +status: string
        +is_checked_in: boolean
        +notes: text
        +created_by_id: bigint
        +created_at: timestamp
        +updated_at: timestamp
        +event()
        +guest()
        +room()
        +payments()
        +created_by()
        +rooms()
        +getRemainingBalanceAttribute()
    }

    class Payment {
        +id: bigint
        +reservation_id: bigint
        +amount: decimal
        +payment_method: string
        +payment_date: date
        +transaction_id: string
        +status: string
        +payment_proof: string
        +notes: text
        +created_at: timestamp
        +updated_at: timestamp
        +reservation()
    }

    class Event {
        +id: bigint
        +name: string
        +description: text
        +price: decimal
        +image: string
        +is_active: boolean
        +capacity: integer
        +inclusions: text
        +addons: text
        +terms: text
        +duration: integer
        +created_at: timestamp
        +updated_at: timestamp
        +reservations()
    }

    class Room {
        +id: bigint
        +name: string
        +description: text
        +capacity: integer
        +price_per_hour: decimal
        +image: string
        +is_available: boolean
        +is_combinable: boolean
        +is_virtual: boolean
        +created_at: timestamp
        +updated_at: timestamp
        +reservations()
        +setups()
        +images()
        +components()
        +parents()
        +reservationsMany()
    }

    class RoomSetup {
        +id: bigint
        +room_id: bigint
        +setup_type: string
        +capacity: integer
        +notes: text
        +created_at: timestamp
        +updated_at: timestamp
        +room()
    }

    class RoomImage {
        +id: bigint
        +room_id: bigint
        +image_path: string
        +created_at: timestamp
        +updated_at: timestamp
        +room()
    }

    class GuestReview {
        +id: bigint
        +name: string
        +review: text
        +stars: integer
        +date: date
        +created_at: timestamp
        +updated_at: timestamp
    }

    class Gallery {
        +id: bigint
        +title: string
        +description: text
        +type: string
        +file_path: string
        +event_date: date
        +category: string
        +created_at: timestamp
        +updated_at: timestamp
    }

    %% Relationships with proper notation
    User "1" --> "1..*" Guest : creates
    Guest "1" --> "0..*" User : belongs to
    Guest "1" --> "1..*" Reservation : makes
    Reservation "1" --> "1" Guest : belongs to
    Event "1" --> "1..*" Reservation : has
    Reservation "1" --> "1" Event : includes
    Room "1" --> "0..*" Reservation : used in
    Reservation "1" --> "1..*" Room : uses
    Reservation "1" --> "1..*" Payment : generates
    Payment "1" --> "1" Reservation : belongs to
    Room "1" --> "1..*" RoomSetup : has
    RoomSetup "1" --> "1" Room : configures
    Room "1" --> "1..*" RoomImage : contains
    RoomImage "1" --> "1" Room : shows
    User "1" --> "1..*" Reservation : creates
    Reservation "1" --> "0..1" User : created by
```

---

## 📊 **Database Schema Overview**

### **Core Entities**

| Entity          | Description                  | Key Features                      |
| --------------- | ---------------------------- | --------------------------------- |
| **User**        | System users (admin/regular) | Authentication, role management   |
| **Guest**       | Event attendees/customers    | Contact info, company details     |
| **Reservation** | Booking records              | Event + Room + Guest combination  |
| **Payment**     | Financial transactions       | Multiple payments per reservation |
| **Event**       | Event types/packages         | Pricing, capacity, terms          |
| **Room**        | Venue spaces                 | Capacity, pricing, availability   |

### **Supporting Entities**

| Entity          | Description                | Purpose                    |
| --------------- | -------------------------- | -------------------------- |
| **RoomSetup**   | Room configuration options | Different layouts per room |
| **RoomImage**   | Room photos                | Visual gallery             |
| **GuestReview** | Customer feedback          | Rating and reviews         |
| **Gallery**     | Event photos               | Portfolio showcase         |

---

## 🔗 **Relationship Matrix**

| From Entity | To Entity   | Relationship Type | Cardinality | Description                    |
| ----------- | ----------- | ----------------- | ----------- | ------------------------------ |
| User        | Guest       | 1:N               | 1 → 1..\*   | User creates/manages guests    |
| Guest       | User        | N:1               | 1 → 0..1    | Guest belongs to user          |
| Guest       | Reservation | 1:N               | 1 → 1..\*   | Guest makes reservations       |
| Reservation | Guest       | N:1               | 1 → 1       | Reservation belongs to guest   |
| Event       | Reservation | 1:N               | 1 → 1..\*   | Event has many bookings        |
| Reservation | Event       | N:1               | 1 → 1       | Reservation includes event     |
| Room        | Reservation | N:N               | 1 → 0..\*   | Rooms can be combined          |
| Reservation | Room        | N:N               | 1 → 1..\*   | Reservation uses rooms         |
| Reservation | Payment     | 1:N               | 1 → 1..\*   | Multiple payments allowed      |
| Payment     | Reservation | N:1               | 1 → 1       | Payment belongs to reservation |
| Room        | RoomSetup   | 1:N               | 1 → 1..\*   | Multiple setup options         |
| RoomSetup   | Room        | N:1               | 1 → 1       | Setup configures room          |
| Room        | RoomImage   | 1:N               | 1 → 1..\*   | Multiple photos per room       |
| RoomImage   | Room        | N:1               | 1 → 1       | Image shows room               |
| User        | Reservation | 1:N               | 1 → 1..\*   | User creates reservations      |
| Reservation | User        | N:1               | 1 → 0..1    | Reservation created by user    |

---

## 🎯 **Key Business Rules**

### **Reservation Flow**

1. **User** creates **Guest** profile
2. **Guest** selects **Event** and **Room(s)**
3. **Reservation** is created with total amount
4. **Payment(s)** are recorded against reservation
5. **RoomSetup** defines room configuration
6. **GuestReview** provides feedback

### **Multi-Room Support**

-   **Room** can be combined with other rooms
-   **Reservation** can use multiple rooms
-   **RoomSetup** defines capacity per configuration
-   **RoomImage** shows different angles/views

### **Payment Tracking**

-   **Reservation** tracks total vs paid amounts
-   **Payment** records individual transactions
-   **Payment** includes proof of payment
-   Multiple payment methods supported

---

## 🏗️ **System Architecture**

```
┌─────────────────────────────────────────────────────────────────┐
│                        PRESENTATION LAYER                      │
├─────────────────────────────────────────────────────────────────┤
│  • Admin Dashboard    • Guest Booking    • Payment Gateway    │
│  • Event Management   • Room Gallery     • Review System      │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        APPLICATION LAYER                       │
├─────────────────────────────────────────────────────────────────┤
│  • Controllers        • Services         • Middleware         │
│  • Request/Response   • Authentication   • Authorization      │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                         DOMAIN LAYER                          │
├─────────────────────────────────────────────────────────────────┤
│  • Models            • Relationships     • Business Logic     │
│  • Eloquent ORM      • Validation       • Events/Listeners   │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                       INFRASTRUCTURE LAYER                    │
├─────────────────────────────────────────────────────────────────┤
│  • Database          • File Storage     • Email Service      │
│  • Migrations        • Seeders         • Queue System       │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📈 **Data Flow Diagram**

```
Guest Registration → Event Selection → Room Booking → Payment → Confirmation
       │                    │              │           │           │
       ▼                    ▼              ▼           ▼           ▼
    Guest Table         Event Table    Room Table  Payment Table  Email
       │                    │              │           │           │
       └────────────────────┼──────────────┼───────────┼───────────┘
                            ▼              ▼           ▼
                    Reservation Table ←───┴───────────┴───────────┘
```

---

## 🎨 **Entity Relationship Summary**

-   **8 Main Entities** with clear responsibilities
-   **Proper normalization** to avoid data redundancy
-   **Flexible relationships** supporting complex business scenarios
-   **Audit trail** with created_at/updated_at timestamps
-   **Soft relationships** allowing for future extensions

---

_Generated for EventEase Event Management System_
_Version: 1.0 | Date: 2024_
