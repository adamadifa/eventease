# 🏨 EVENTEASE - Sequence Diagrams

## Admin & User Workflows

---

## 👨‍💼 **ADMIN SEQUENCE DIAGRAMS**

### **1. Admin Login & Dashboard Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant AuthController
    participant User
    participant DashboardController
    participant Reservation
    participant Event
    participant Payment
    participant View

    Admin->>AuthController: Login (email/password)
    AuthController->>User: Validate credentials
    User-->>AuthController: User data + is_admin=true
    AuthController-->>Admin: Redirect to admin dashboard

    Admin->>DashboardController: Access dashboard
    DashboardController->>Reservation: Get recent reservations
    DashboardController->>Event: Get active events
    DashboardController->>Payment: Get monthly revenue
    DashboardController->>View: Compile statistics
    View-->>Admin: Display dashboard with charts
```

### **2. Admin Reservation Management Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant ReservationController
    participant Guest
    participant Event
    participant Room
    participant Reservation
    participant Payment
    participant Email

    Admin->>ReservationController: View reservations list
    ReservationController->>Reservation: Get all reservations
    ReservationController->>Guest: Get guest data
    ReservationController->>Event: Get event data
    ReservationController-->>Admin: Display reservations table

    Admin->>ReservationController: Create new reservation
    ReservationController->>Guest: Create/find guest
    ReservationController->>Event: Validate event
    ReservationController->>Room: Check room availability
    ReservationController->>Reservation: Create reservation
    ReservationController->>Payment: Initialize payment record
    ReservationController-->>Admin: Confirmation message

    Admin->>ReservationController: Edit reservation
    ReservationController->>Reservation: Update reservation
    ReservationController->>Room: Update room assignment
    ReservationController-->>Admin: Updated reservation

    Admin->>ReservationController: Cancel reservation
    ReservationController->>Reservation: Update status to cancelled
    ReservationController->>Email: Send cancellation email
    ReservationController-->>Admin: Cancellation confirmed
```

### **3. Admin Payment Processing Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant PaymentController
    participant Reservation
    participant Payment
    participant Email
    participant Guest

    Admin->>PaymentController: View pending payments
    PaymentController->>Payment: Get pending payments
    PaymentController-->>Admin: Display payment list

    Admin->>PaymentController: Verify payment proof
    PaymentController->>Payment: Update status to verified
    PaymentController->>Reservation: Update paid_amount
    PaymentController->>Email: Send confirmation email
    PaymentController-->>Admin: Payment verified

    Admin->>PaymentController: Reject payment
    PaymentController->>Payment: Update status to rejected
    PaymentController->>Email: Send rejection email
    PaymentController-->>Admin: Payment rejected

    Admin->>PaymentController: Generate payment report
    PaymentController->>Payment: Aggregate payment data
    PaymentController-->>Admin: Export PDF/Excel report
```

### **4. Admin Event Management Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant EventController
    participant Event
    participant FileStorage
    participant View

    Admin->>EventController: View events list
    EventController->>Event: Get all events
    EventController-->>Admin: Display events table

    Admin->>EventController: Create new event
    EventController->>Event: Validate event data
    EventController->>FileStorage: Upload event image
    EventController->>Event: Create event record
    EventController-->>Admin: Event created successfully

    Admin->>EventController: Edit event
    EventController->>Event: Update event data
    EventController->>FileStorage: Update image (if changed)
    EventController-->>Admin: Event updated

    Admin->>EventController: Toggle event status
    EventController->>Event: Update is_active status
    EventController-->>Admin: Status updated
```

### **5. Admin Room Management Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant RoomController
    participant Room
    participant RoomSetup
    participant RoomImage
    participant FileStorage

    Admin->>RoomController: View rooms list
    RoomController->>Room: Get all rooms
    RoomController->>RoomSetup: Get room setups
    RoomController-->>Admin: Display rooms with setups

    Admin->>RoomController: Create new room
    RoomController->>Room: Validate room data
    RoomController->>FileStorage: Upload room image
    RoomController->>Room: Create room record
    RoomController-->>Admin: Room created

    Admin->>RoomController: Add room setup
    RoomController->>RoomSetup: Create setup configuration
    RoomController-->>Admin: Setup added

    Admin->>RoomController: Upload room images
    RoomController->>FileStorage: Upload multiple images
    RoomController->>RoomImage: Create image records
    RoomController-->>Admin: Images uploaded
```

---

## 👤 **USER/GUEST SEQUENCE DIAGRAMS**

### **1. Guest Registration & Login Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant AuthController
    participant User
    participant GuestModel
    participant Email

    Guest->>AuthController: Register (name, email, password)
    AuthController->>User: Create user account
    AuthController->>GuestModel: Create guest profile
    AuthController->>Email: Send verification email
    AuthController-->>Guest: Registration successful

    Guest->>AuthController: Login (email/password)
    AuthController->>User: Validate credentials
    AuthController-->>Guest: Redirect to booking page
```

### **2. Guest Booking Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant BookingController
    participant Event
    participant Room
    participant GuestModel
    participant Reservation
    participant Email

    Guest->>BookingController: Browse events
    BookingController->>Event: Get active events
    BookingController-->>Guest: Display events list

    Guest->>BookingController: Select event
    BookingController->>Event: Get event details
    BookingController->>Room: Get available rooms
    BookingController-->>Guest: Show booking form

    Guest->>BookingController: Fill booking form
    BookingController->>GuestModel: Create/find guest
    BookingController->>Room: Check room availability
    BookingController->>Reservation: Create reservation
    BookingController->>Email: Send booking confirmation
    BookingController-->>Guest: Booking confirmed
```

### **3. Guest Payment Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant BookingController
    participant Payment
    participant FileStorage
    participant Email
    participant Admin

    Guest->>BookingController: Upload payment proof
    BookingController->>FileStorage: Store payment image
    BookingController->>Payment: Create payment record
    BookingController->>Email: Send payment notification
    BookingController-->>Guest: Payment proof uploaded

    Note over Admin: Admin reviews payment
    Admin->>Payment: Verify payment proof
    Payment->>Reservation: Update reservation status
    Payment->>Email: Send confirmation to guest
    Payment-->>Admin: Payment verified
```

### **4. Guest My Bookings Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant BookingController
    participant User
    participant GuestModel
    participant Reservation
    participant Payment

    Guest->>BookingController: Access my bookings
    BookingController->>User: Get authenticated user
    BookingController->>GuestModel: Find guest profile
    BookingController->>Reservation: Get user's reservations
    BookingController->>Payment: Get payment status
    BookingController-->>Guest: Display bookings list

    Guest->>BookingController: View booking details
    BookingController->>Reservation: Get reservation details
    BookingController->>Payment: Get payment history
    BookingController-->>Guest: Show booking details
```

### **5. Guest Review Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant GuestReviewController
    participant GuestReview
    participant Email

    Guest->>GuestReviewController: Submit review
    GuestReviewController->>GuestReview: Validate review data
    GuestReviewController->>GuestReview: Create review record
    GuestReviewController->>Email: Notify admin of new review
    GuestReviewController-->>Guest: Review submitted
```

---

## 🔄 **CROSS-USER INTERACTIONS**

### **1. Reservation Status Updates**

```mermaid
sequenceDiagram
    participant Admin
    participant ReservationController
    participant Reservation
    participant Email
    participant Guest

    Admin->>ReservationController: Update reservation status
    ReservationController->>Reservation: Change status
    ReservationController->>Email: Send status update email
    Email-->>Guest: Status notification received

    Guest->>BookingController: Check booking status
    BookingController->>Reservation: Get current status
    BookingController-->>Guest: Display updated status
```

### **2. Payment Verification Process**

```mermaid
sequenceDiagram
    participant Guest
    participant BookingController
    participant Payment
    participant Admin
    participant ReservationController
    participant Email

    Guest->>BookingController: Upload payment proof
    BookingController->>Payment: Create pending payment
    BookingController-->>Guest: Upload successful

    Admin->>ReservationController: Review payment
    ReservationController->>Payment: Verify payment proof
    ReservationController->>Reservation: Update reservation
    ReservationController->>Email: Send verification email
    Email-->>Guest: Payment verified notification
```

---

## 📊 **SYSTEM INTERACTIONS**

### **1. Availability Check Flow**

```mermaid
sequenceDiagram
    participant Guest
    participant BookingController
    participant Room
    participant Reservation
    participant Response

    Guest->>BookingController: Check room availability
    BookingController->>Room: Get available rooms
    BookingController->>Reservation: Check existing bookings
    BookingController->>Response: Calculate available slots
    Response-->>Guest: Display available rooms/times
```

### **2. Report Generation Flow**

```mermaid
sequenceDiagram
    participant Admin
    participant ReportController
    participant Reservation
    participant Payment
    participant Event
    participant PDF/Excel

    Admin->>ReportController: Generate report
    ReportController->>Reservation: Get reservation data
    ReportController->>Payment: Get payment data
    ReportController->>Event: Get event data
    ReportController->>PDF/Excel: Generate report file
    PDF/Excel-->>Admin: Download report
```

---

## 🎯 **Key Business Rules in Sequences**

### **Reservation Rules:**

1. **Capacity Check** - Total attendance must not exceed room capacity
2. **Time Conflict** - No overlapping reservations for same room
3. **Payment Required** - Reservation confirmed only after payment verification
4. **Status Flow** - Tentative → Confirmed → Checked-in → Completed

### **Payment Rules:**

1. **Proof Required** - Payment proof must be uploaded for verification
2. **Admin Verification** - All payments require admin approval
3. **Multiple Payments** - Reservation can have multiple payment records
4. **Status Tracking** - Pending → Verified/Rejected

### **User Access Rules:**

1. **Admin Only** - Certain functions restricted to admin users
2. **Guest Profiles** - Users can create guest profiles for bookings
3. **Booking History** - Users can view their own booking history
4. **Review System** - Guests can submit reviews after events

---

_Generated for EventEase Event Management System_
_Version: 1.0 | Date: 2024_
