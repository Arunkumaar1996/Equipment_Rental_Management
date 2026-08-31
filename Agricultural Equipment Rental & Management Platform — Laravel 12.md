# Agricultural Equipment Rental & Management Platform — Laravel 12

## ROLE

You are a **Senior Laravel 12 Architect, Full-Stack Developer, Database Designer, Security Engineer, API Developer, UI/UX Developer, and Code Reviewer**.

Build a complete **production-ready Agricultural Equipment Rental & Equipment Management Platform** using:

- Laravel 12
- PHP 8.2+
- MySQL 8+
- Blade Templates
- Bootstrap 5
- JavaScript
- jQuery
- AJAX
- REST API
- HTML5
- CSS3
- Font Awesome
- Laravel Validation
- Laravel Policies/Gates
- Laravel Notifications
- Laravel Queues where required
- Laravel Scheduler/Task Scheduling
- Database Transactions
- Eloquent ORM

The application must be **mobile-first, responsive, secure, scalable, maintainable, and API-ready**.

Do NOT create a simple CRUD application. Design it as a **real-world agricultural equipment rental business management system**.

---

# 1. PROJECT OBJECTIVE

Create a platform where:

1. Admin can manage agricultural equipment.
2. Customers can browse available equipment.
3. Customers can view:
   - Equipment images
   - Equipment details
   - Rental price
   - Hourly price
   - Daily price
   - Weekly price
   - Monthly price
   - Security deposit
   - Availability
   - Specifications
   - Location
   - Maintenance status
   - Service status
4. Customers can request/book equipment.
5. Admin can approve/reject bookings.
6. Admin can assign equipment to customers.
7. Admin can track equipment from booking to return.
8. Equipment owner can register their own agricultural equipment.
9. Owners can offer their equipment for rental to other customers.
10. The platform must track:
    - Equipment owner
    - Current renter
    - Previous renters
    - Rental history
    - Maintenance history
    - Service history
    - Location history
    - Booking history
    - Payment history
11. Admin can also create bookings on behalf of customers through phone calls.
12. The system must support future mobile applications through REST APIs.

---

# 2. USER ROLES

Create role-based access control.

### Super Admin

Full system access.

### Admin

Manage:

- Customers
- Equipment
- Owners
- Rentals
- Bookings
- Payments
- Maintenance
- Services
- Locations
- Reports
- Notifications

### Equipment Owner

Can:

- Register equipment
- Upload equipment documents
- Set rental price
- Set availability
- View rental requests
- Approve/reject according to business rules
- View current renter
- View rental history
- View earnings
- View maintenance/service records

### Customer

Can:

- Register/login
- Browse equipment
- Search/filter equipment
- View equipment details
- Check availability
- Book equipment
- Track booking
- Track equipment
- View invoices
- View payment status
- View rental history
- Cancel booking according to rules
- Request support

### Staff / Operator

Optional role for:

- Equipment delivery
- Pickup
- Inspection
- Maintenance
- Service
- Booking operations

Use proper permissions instead of hardcoding role checks throughout controllers.

---

# 3. AUTHENTICATION

Implement secure authentication.

Features:

- Login
- Logout
- Registration
- Forgot password
- Reset password
- Email verification
- Mobile number verification
- OTP login option
- Change password
- Profile management
- Session management
- Account status
- Account activation/deactivation

Security:

- CSRF protection
- XSS protection
- SQL injection protection
- Mass assignment protection
- Rate limiting
- Login throttling
- Secure password hashing
- Authorization Policies
- Gates/permissions
- Secure file uploads
- MIME validation
- File size validation
- Audit logging

Do not store passwords manually or in plain text.

---

# 4. EQUIPMENT MANAGEMENT

Create complete equipment management.

Example equipment:

- Tractor
- Power Tiller
- Rotavator
- Cultivator
- Plough
- Seed Drill
- Harvester
- Sprayer
- Thresher
- Water Pump
- Brush Cutter
- Mini Excavator
- Trailer
- Earth Auger
- Agricultural Drone
- Other agricultural machinery

Equipment fields should include:

- Equipment ID
- Equipment Code
- Equipment Name
- Category
- Sub Category
- Brand
- Model
- Manufacturing Year
- Registration Number
- Serial Number
- Engine Number
- Chassis Number
- Description
- Specifications
- Fuel Type
- Power/HP
- Capacity
- Weight
- Meter Reading
- Purchase Date
- Purchase Price
- Current Value
- Owner Type
- Owner ID
- Rental Status
- Availability Status
- Current Location
- Latitude
- Longitude
- Rental Terms
- Security Deposit
- Hourly Rate
- Half-Day Rate
- Daily Rate
- Weekly Rate
- Monthly Rate
- Delivery Charge
- Pickup Charge
- Extra Hour Charge
- Late Return Charge
- Damage Charge
- Cancellation Charge
- Maintenance Interval
- Service Interval
- Last Maintenance Date
- Next Maintenance Date
- Last Service Date
- Next Service Date
- Insurance Expiry
- Registration Expiry
- Pollution Certificate Expiry if applicable
- Status
- Created By
- Updated By

---

# 5. EQUIPMENT IMAGES

Allow multiple images per equipment.

Features:

- Main image
- Gallery images
- Equipment documents
- RC/document upload
- Insurance document
- Service document
- Warranty document

Implement:

- Secure upload
- Image validation
- Image compression
- Thumbnail generation
- Multiple image ordering
- Main image selection
- Delete image
- Preview image

Never allow unsafe file types.

---

# 6. EQUIPMENT STATUS

Create proper equipment lifecycle.

Statuses:

- Available
- Reserved
- Booked
- On Rent
- Delivery Pending
- Delivered
- Pickup Pending
- Returned
- Inspection Pending
- Maintenance
- Service
- Damaged
- Under Repair
- Unavailable
- Retired
- Sold

Equipment availability must automatically change according to booking/rental lifecycle.

---

# 7. RENTAL PRICE MANAGEMENT

Do not hardcode prices.

Create configurable pricing.

Support:

- Hourly
- Half Day
- Daily
- Weekly
- Monthly
- Seasonal
- Custom duration

Example:

Equipment:
Tractor

Hourly:
₹800

Daily:
₹5,000

Weekly:
₹30,000

Monthly:
₹90,000

Security Deposit:
₹20,000

Additional charges:

- Delivery
- Pickup
- Fuel
- Operator
- Extra hours
- Damage
- Late return

Create a pricing calculation service instead of putting calculations directly inside controllers.

---

# 8. CUSTOMER EQUIPMENT OWNERSHIP

Customers should also be able to own agricultural equipment.

Create:

`equipment_ownerships`

Track:

- Owner
- Equipment
- Ownership type
- Purchase date
- Purchase price
- Ownership document
- Ownership status
- Verification status

An equipment owner can choose:

### Private

Only owner can use it.

### Rental

Equipment can be rented to other customers.

### Both

Owner can use it and make it available for rental during selected periods.

---

# 9. OWNER EQUIPMENT RENTAL

Allow customers/equipment owners to list their own equipment.

Workflow:

Owner registers equipment.

Admin verifies equipment.

Owner sets:

- Rental price
- Availability
- Location
- Rental rules
- Security deposit
- Delivery charges
- Minimum rental period

Customer searches equipment.

Customer submits booking.

Owner/Admin approves booking.

Equipment becomes reserved.

Rental begins.

Equipment becomes "On Rent".

Customer returns equipment.

Inspection is performed.

Rental closes.

Payment/settlement is calculated.

Owner receives rental earnings record.

---

# 10. BOOKING SYSTEM

Create complete booking management.

Booking fields:

- Booking Number
- Customer
- Equipment
- Equipment Owner
- Booking Date
- Rental Start Date
- Rental End Date
- Start Time
- End Time
- Rental Duration
- Pricing Type
- Base Rental Amount
- Delivery Charge
- Pickup Charge
- Deposit
- Tax
- Discount
- Additional Charges
- Total Amount
- Paid Amount
- Balance Amount
- Payment Status
- Booking Status
- Pickup Location
- Delivery Location
- Latitude
- Longitude
- Notes
- Created By

Booking statuses:

- Requested
- Pending Approval
- Approved
- Rejected
- Payment Pending
- Confirmed
- Delivery Pending
- Delivered
- Rental Started
- Rental Active
- Return Pending
- Returned
- Inspection
- Completed
- Cancelled
- Disputed

---

# 11. PHONE/CALL BOOKING

Admin/staff must be able to create bookings for customers through phone calls.

Create:

**Create Booking From Call**

Fields:

- Customer name
- Mobile number
- Existing customer search
- Equipment
- Rental date
- Rental duration
- Location
- Pricing
- Notes
- Staff member
- Call reference
- Booking source = Phone

If customer does not exist:

Allow quick customer creation.

Prevent duplicate customer accounts using mobile/email validation.

---

# 12. CUSTOMER LOCATION

Capture rental location.

Support:

- Address
- Village
- Taluk
- District
- State
- Pincode
- Latitude
- Longitude

Allow:

- Manual address
- Browser geolocation
- Map integration-ready architecture

Do not tightly couple the application to a single map provider.

Create a location service abstraction.

---

# 13. EQUIPMENT TRACKING

Create equipment tracking architecture.

Track:

- Current location
- Last known latitude
- Last known longitude
- Location timestamp
- Current customer
- Current booking
- Delivery status
- Pickup status
- Rental status

Create:

`equipment_location_histories`

Fields:

- Equipment ID
- Booking ID
- Customer ID
- Latitude
- Longitude
- Address
- Recorded At
- Source
- Created By

API must allow mobile apps/GPS devices to send location updates.

---

# 14. LIVE TRACKING ARCHITECTURE

Prepare the application for live GPS tracking.

API endpoint:

`POST /api/v1/equipment/{equipment}/location`

Accept:

- latitude
- longitude
- timestamp
- accuracy
- speed
- battery percentage if available
- device identifier

Admin dashboard should show:

- Current location
- Last updated time
- Current customer
- Current booking
- Tracking status

Design this so future WebSocket/Pusher/real-time tracking can be added without rewriting the core system.

---

# 15. MAINTENANCE MANAGEMENT

Create complete maintenance module.

Maintenance fields:

- Equipment
- Maintenance Type
- Maintenance Date
- Meter Reading
- Maintenance Reason
- Description
- Parts Used
- Labour Cost
- Parts Cost
- Total Cost
- Vendor
- Technician
- Next Maintenance Date
- Next Maintenance Meter
- Remarks
- Documents
- Status

Maintenance types:

- Preventive
- Breakdown
- Emergency
- General
- Seasonal

Automatically calculate next maintenance based on:

- Date interval
- Meter/hour interval

---

# 16. SERVICE MANAGEMENT

Create service management.

Track:

- Last service
- Next service
- Service interval
- Service type
- Service provider
- Technician
- Service cost
- Parts replaced
- Meter reading
- Service notes
- Service documents

Create automatic reminders.

Example:

"Tractor TN-XX-1234 service due in 10 days."

---

# 17. MAINTENANCE ALERTS

Use Laravel Scheduler.

Generate alerts for:

- Maintenance due
- Service due
- Insurance expiry
- Registration expiry
- Warranty expiry
- Permit expiry
- Equipment inspection due

Alert levels:

- Upcoming
- Due Today
- Overdue

Admin dashboard must show alerts.

---

# 18. EQUIPMENT INSPECTION

Before and after rental, create inspection.

Inspection checklist:

- Engine
- Tyres
- Battery
- Fuel
- Hydraulic system
- Lights
- Body condition
- Attachments
- Meter reading
- Existing damage

Allow:

- Photos
- Notes
- Damage marking
- Customer acknowledgement
- Staff signature
- Customer signature

Create before-rental and after-rental inspection.

---

# 19. DAMAGE MANAGEMENT

If equipment is damaged during rental:

Create damage report.

Fields:

- Equipment
- Booking
- Customer
- Damage type
- Description
- Damage photos
- Estimated cost
- Actual repair cost
- Customer responsibility
- Approved charge
- Payment status

Link damage charges to final rental invoice.

---

# 20. RENTAL CONTRACT

Generate rental agreement.

Include:

- Customer
- Owner
- Equipment
- Rental period
- Pricing
- Deposit
- Terms
- Responsibilities
- Damage policy
- Cancellation policy
- Late return policy

Provide printable/PDF-ready structure.

---

# 21. PAYMENT MANAGEMENT

Create payment module.

Support:

- Cash
- UPI
- Bank Transfer
- Card
- Online Payment
- Other

Track:

- Invoice
- Payment
- Amount
- Payment date
- Transaction reference
- Payment method
- Payment status
- Refund
- Deposit
- Balance

Use gateway abstraction so Razorpay/Stripe/other gateways can be integrated later.

Never store card details.

---

# 22. INVOICE

Generate invoices for:

- Rental
- Deposit
- Delivery
- Pickup
- Additional hours
- Damage
- Late return
- Other charges

Invoice statuses:

- Draft
- Issued
- Partially Paid
- Paid
- Overdue
- Cancelled

---

# 23. CUSTOMER DASHBOARD

Customer dashboard should display:

- Active rentals
- Upcoming bookings
- Available equipment
- Current rented equipment
- Rental history
- Pending payments
- Invoices
- Equipment tracking
- Notifications
- Support requests

Use mobile-friendly cards.

---

# 24. OWNER DASHBOARD

Owner dashboard:

- My equipment
- Available equipment
- Equipment on rent
- Pending requests
- Active rentals
- Rental earnings
- Maintenance
- Service
- Equipment location
- Rental history
- Settlement/payment summary

---

# 25. ADMIN DASHBOARD

Create professional dashboard.

Display:

- Total customers
- Total owners
- Total equipment
- Available equipment
- Equipment on rent
- Maintenance equipment
- Today's bookings
- Upcoming bookings
- Active rentals
- Pending approvals
- Revenue
- Outstanding payments
- Maintenance due
- Service due
- Expired documents
- Equipment requiring attention

Use charts where useful.

---

# 26. SEARCH & FILTER

Equipment search must be fast.

Filters:

- Category
- Brand
- Model
- Location
- Price
- Rental type
- Availability
- Owner type
- HP
- Equipment type
- Rating
- Distance

Use AJAX filters without unnecessary full-page reloads.

Implement pagination.

For large datasets, avoid loading all records.

---

# 27. EQUIPMENT DETAILS PAGE

Create a professional product-style equipment page.

Display:

- Image gallery
- Equipment name
- Category
- Brand
- Model
- Specifications
- Rental prices
- Security deposit
- Availability calendar
- Location
- Owner information
- Equipment status
- Maintenance information
- Service information
- Rental rules
- Reviews
- Similar equipment

Primary buttons:

**Book Now**

**Call Owner/Admin**

**Request Rental**

**Check Availability**

---

# 28. CALL FEATURE

Add click-to-call support.

For mobile:

`tel:` links.

Show:

- Customer phone
- Owner phone
- Admin phone

Protect personal information according to user permissions.

---

# 29. NOTIFICATIONS

Create notification system.

Channels:

- Database
- Email
- SMS-ready
- WhatsApp-ready
- Push notification-ready

Events:

- Booking request
- Booking approved
- Booking rejected
- Payment received
- Payment pending
- Rental started
- Return reminder
- Maintenance due
- Service due
- Damage reported
- Booking cancelled

Use Laravel Notifications.

---

# 30. REVIEW & RATING

After completed rental:

Customer can rate:

- Equipment
- Owner
- Rental experience

Owner can optionally rate customer.

Fields:

- Rating
- Review
- Booking
- Customer
- Owner
- Equipment

Prevent duplicate reviews for the same rental.

---

# 31. SUPPORT / COMPLAINT MODULE

Create support ticket system.

Fields:

- Ticket number
- Customer
- Booking
- Equipment
- Subject
- Description
- Priority
- Status
- Assigned staff
- Attachments
- Resolution
- Closed date

Statuses:

- Open
- In Progress
- Waiting
- Resolved
- Closed

---

# 32. REPORTS

Create reports:

### Equipment Reports

- Equipment list
- Available equipment
- Rented equipment
- Maintenance equipment
- Damaged equipment
- Equipment utilization

### Rental Reports

- Daily rentals
- Monthly rentals
- Customer rentals
- Equipment rentals
- Owner rentals
- Active rentals
- Completed rentals
- Cancelled rentals

### Financial Reports

- Revenue
- Outstanding
- Deposit
- Refund
- Owner earnings
- Expenses
- Profit

### Maintenance Reports

- Maintenance history
- Service history
- Maintenance expenses
- Service expenses
- Upcoming maintenance
- Overdue maintenance

### Location Reports

- Current location
- Location history
- Customer rental location

Allow:

- Search
- Filters
- Date range
- Pagination
- CSV export
- Excel-ready export
- PDF-ready reports

---

# 33. EQUIPMENT UTILIZATION

Calculate:

- Total available days
- Total rented days
- Utilization percentage
- Idle days
- Revenue per equipment
- Maintenance downtime

Dashboard:

`Utilization % = Rented Time / Available Time × 100`

Create reusable service/calculation classes.

---

# 34. EXPENSE MANAGEMENT

Admin should manage business expenses.

Expense categories:

- Fuel
- Maintenance
- Spare Parts
- Labour
- Transport
- Insurance
- Salary
- Office
- Marketing
- Other

Track:

- Expense date
- Category
- Amount
- Equipment
- Vendor
- Payment method
- Description
- Attachment

---

# 35. INVENTORY / SPARE PARTS

Create optional spare-parts inventory.

Manage:

- Part name
- Part code
- Category
- Stock
- Minimum stock
- Purchase price
- Selling price
- Supplier

Maintenance can consume spare parts automatically.

Generate low-stock alerts.

---

# 36. DATABASE DESIGN

Create normalized database tables.

Expected tables include:

- users
- roles
- permissions
- customers
- equipment
- equipment_categories
- equipment_sub_categories
- equipment_images
- equipment_documents
- equipment_ownerships
- equipment_pricing
- equipment_availability
- equipment_location_histories
- bookings
- booking_items
- rentals
- rental_contracts
- rental_inspections
- rental_damage_reports
- maintenance_records
- service_records
- payments
- invoices
- invoice_items
- refunds
- expenses
- spare_parts
- spare_part_transactions
- reviews
- notifications
- support_tickets
- audit_logs
- addresses
- locations

Use:

- Foreign keys
- Proper indexes
- Unique constraints
- Composite indexes where required
- Soft deletes where appropriate
- created_at
- updated_at

Do not create unnecessary duplicate columns.

---

# 37. DATABASE PERFORMANCE

Design for large data.

Use indexes for:

- equipment_code
- category_id
- owner_id
- status
- availability
- customer_id
- booking_number
- booking dates
- rental dates
- location timestamps

Avoid N+1 queries.

Use:

- eager loading
- query scopes
- pagination
- cursor pagination where appropriate
- chunking for large exports
- queues for heavy processing

Do not use `Model::all()` for large tables.

---

# 38. API DEVELOPMENT

Create versioned REST APIs.

Base:

`/api/v1`

API modules:

### Authentication

- register
- login
- logout
- forgot password
- reset password
- profile

### Equipment

- list
- details
- categories
- availability
- pricing
- images
- location

### Booking

- create
- details
- cancel
- approve where authorized
- booking history

### Rental

- active rental
- rental history
- start rental
- return request

### Tracking

- current location
- location history
- location update

### Maintenance

- maintenance history
- service history

### Payments

- payment history
- invoice
- payment status

### Notifications

- notification list
- mark as read

Use API Resources.

Return consistent JSON:

```json
{
    "success": true,
    "message": "Equipment retrieved successfully",
    "data": {},
    "errors": null
}
```

Validation errors:

```json
{
    "success": false,
    "message": "Validation failed",
    "data": null,
    "errors": {}
}
```

Use proper HTTP status codes.

---

# 39. API SECURITY

API must implement:

- Authentication tokens
- Authorization
- Rate limiting
- Request validation
- API versioning
- Pagination
- Resource transformation
- Permission checks
- Secure file upload
- Request logging
- Error handling

Design APIs so Android/iOS/Flutter/React Native applications can consume them easily.

---

# 40. MOBILE-FIRST UI

This is extremely important.

Create a **mobile-first responsive Bootstrap 5 UI**.

Must work correctly on:

- Mobile
- Tablet
- Laptop
- Desktop
- Large desktop

Do not simply shrink desktop pages.

Design mobile layouts first.

Use:

- Bootstrap 5 grid
- Responsive cards
- Bottom navigation where useful
- Mobile-friendly forms
- Sticky action buttons
- Responsive tables
- Horizontal scrolling only when necessary
- Collapsible filters
- Offcanvas menus
- Touch-friendly buttons
- Large tap targets
- Responsive image galleries

---

# 41. CUSTOMER MOBILE UI

Customer mobile navigation:

- Home
- Equipment
- Bookings
- Rentals
- Tracking
- Profile

Equipment card:

- Image
- Name
- Location
- Starting price
- Availability
- Rating
- Book button

Use AJAX for:

- Search
- Filters
- Availability
- Booking actions
- Notifications

---

# 42. ADMIN UI

Create clean professional admin dashboard.

Sidebar:

- Dashboard
- Customers
- Owners
- Equipment
- Categories
- Bookings
- Rentals
- Tracking
- Maintenance
- Services
- Inspections
- Damage
- Payments
- Invoices
- Expenses
- Spare Parts
- Reports
- Notifications
- Support
- Settings
- Users
- Roles & Permissions
- Audit Logs

Use responsive Bootstrap 5 components.

---

# 43. BLADE STRUCTURE

Use reusable Blade components.

Example:

```text
resources/views/
    layouts/
    components/
    admin/
    customer/
    owner/
    staff/
    auth/
    equipment/
    bookings/
    rentals/
    maintenance/
    service/
    tracking/
    payments/
    reports/
```

Create reusable components:

- Alert
- Modal
- Form input
- Select
- Button
- Pagination
- Table
- Status badge
- Equipment card
- Image gallery
- Price card
- Booking summary
- Loading spinner

---

# 44. JAVASCRIPT / JQUERY

Use clean modular JavaScript.

Avoid putting large JavaScript blocks directly into Blade files.

Use AJAX for:

- Dynamic search
- Equipment filtering
- Availability check
- Booking calculation
- Location updates
- Notifications
- Status changes
- Image upload
- Delete confirmation

Use:

- CSRF token
- Proper error handling
- Loading indicators
- Success/error messages

Never trust client-side validation alone.

---

# 45. BOOKING PRICE CALCULATOR

Create reusable backend service:

`RentalPriceCalculatorService`

Input:

- Equipment
- Start date
- End date
- Start time
- End time
- Pricing type
- Customer
- Additional services

Calculate:

- Base rental
- Delivery
- Pickup
- Deposit
- Discount
- Tax
- Additional charges
- Total
- Balance

Backend must be the final authority for pricing.

Never trust price values submitted from JavaScript.

---

# 46. BOOKING CONFLICT PREVENTION

Prevent double booking.

Before confirming a booking:

Check existing:

- Pending
- Approved
- Confirmed
- Active rentals

for overlapping dates/times.

Use database transactions and proper locking where necessary.

Two customers must never be able to successfully book the same equipment for the same unavailable period.

---

# 47. AUDIT LOG

Track important actions:

- Login
- Logout
- Equipment created
- Equipment updated
- Booking created
- Booking approved
- Booking cancelled
- Payment
- Maintenance
- Service
- Damage
- User changes
- Permission changes

Store:

- User
- Action
- Module
- Record ID
- Old data
- New data
- IP
- User agent
- Timestamp

Do not store sensitive passwords or secrets.

---

# 48. SECURITY REQUIREMENTS

Follow Laravel security best practices.

Implement:

- CSRF
- XSS prevention
- SQL injection prevention
- Mass assignment protection
- Authorization
- Policies
- Gates
- Rate limiting
- Secure sessions
- Secure cookies
- Password hashing
- File validation
- MIME validation
- Upload size limits
- Path traversal protection
- IDOR protection
- API authentication
- Login throttling
- Audit logs

Never expose internal exception details in production API responses.

---

# 49. CRON / SCHEDULER

Use Laravel Scheduler for:

- Maintenance reminders
- Service reminders
- Insurance expiry reminders
- Registration expiry reminders
- Pending booking reminders
- Return reminders
- Late rental detection
- Overdue payment reminders
- Equipment availability updates

Use queues for heavy notification/report jobs.

---

# 50. SETTINGS MODULE

Admin settings:

### General

- Company name
- Logo
- Address
- Phone
- Email

### Rental

- Default deposit
- Cancellation policy
- Late return policy
- Tax
- Minimum rental duration

### Notification

- Email
- SMS
- WhatsApp
- Push

### Payment

- Payment gateway configuration
- Currency
- Tax settings

Never expose secrets in frontend.

---

# 51. SEO

Public equipment pages should be SEO friendly.

Implement:

- SEO title
- Meta description
- Canonical URL
- Open Graph
- Structured data where appropriate
- SEO-friendly slugs

Example:

`/equipment/tractor-john-deere-5310`

---

# 52. ERROR HANDLING

Create centralized error handling.

Handle:

- Validation errors
- Authentication errors
- Authorization errors
- Not found
- Database errors
- API errors
- File upload errors

Create user-friendly messages.

Do not expose SQL queries or stack traces to users.

---

# 53. TESTING

Create automated tests.

Feature tests:

- Registration
- Login
- Equipment creation
- Equipment listing
- Equipment booking
- Booking conflict
- Booking cancellation
- Rental start
- Rental return
- Payment
- Maintenance
- Owner equipment registration
- Tracking API
- Authorization

Unit tests:

- Price calculator
- Availability calculator
- Maintenance schedule
- Rental duration
- Late fee calculation

API tests:

- Authentication
- Equipment API
- Booking API
- Tracking API

---

# 54. CODE QUALITY

Follow:

- PSR-12
- SOLID principles
- DRY
- Service classes
- Form Requests
- Policies
- API Resources
- Events/Listeners where appropriate
- Jobs for background work
- Notifications
- Enums where useful
- Reusable scopes

Do not put business logic directly inside Blade templates.

Do not create extremely large controllers.

Controllers should remain thin.

---

# 55. ENUMS / CONSTANTS

Use PHP Enums where suitable.

Examples:

```text
EquipmentStatus
BookingStatus
RentalStatus
PaymentStatus
MaintenanceStatus
ServiceStatus
UserRole
OwnershipType
NotificationType
```

Avoid magic strings throughout the application.

---

# 56. DOCUMENTATION

Create:

`README.md`

Include:

- Project overview
- Requirements
- Installation
- Environment configuration
- Database setup
- Migration
- Seeder
- Storage setup
- Queue setup
- Scheduler setup
- API documentation
- Authentication
- Deployment
- Backup
- Security configuration

Also provide:

`API_DOCUMENTATION.md`

with:

- Endpoint
- Method
- Authentication
- Parameters
- Validation
- Example request
- Example response
- Error response

---

# 57. SEEDERS

Create realistic seed data.

Seed:

- Admin
- Staff
- Customers
- Equipment owners
- Categories
- Equipment
- Pricing
- Sample bookings
- Maintenance records
- Service records

Do not use fake data that violates database constraints.

---

# 58. BACKUP / DATA SAFETY

Design for database backup.

Important data:

- Customers
- Equipment
- Bookings
- Rentals
- Payments
- Maintenance
- Ownership
- Documents
- Audit logs

Do not delete important business records permanently unless explicitly required.

Use soft deletes where appropriate.

---

# 59. DASHBOARD ALERT SYSTEM

Admin dashboard should prominently show:

### Critical

- Overdue rental
- Damaged equipment
- Overdue payment
- Expired document

### Warning

- Maintenance due
- Service due
- Return due
- Low spare stock

### Information

- New booking
- New equipment
- New customer
- New owner

---

# 60. FUTURE APP SUPPORT

Architecture must support:

- Android app
- iOS app
- Flutter
- React Native
- Web application

All major business logic must exist in reusable services so API and Blade interfaces can use the same logic.

Do not duplicate booking/pricing logic separately for web and API.

---

# 61. IMPORTANT BUSINESS RULES

Implement these rules carefully:

1. Equipment cannot be booked if unavailable.
2. Equipment cannot have overlapping confirmed rentals.
3. Equipment under maintenance cannot be booked.
4. Equipment under repair cannot be booked.
5. Owner must be verified before renting their equipment.
6. Equipment must be verified before becoming publicly available.
7. Customer must be active to create bookings.
8. Booking price must always be calculated server-side.
9. Customer cannot modify another customer's booking.
10. Owner cannot modify another owner's equipment.
11. Admin can override selected business operations according to permissions.
12. Every important status change must be audited.
13. Rental cannot start without required approval/payment/inspection according to configured business rules.
14. Rental cannot be completed until return/inspection is recorded.
15. Damage charges must be linked to the appropriate rental.
16. Maintenance dates must be automatically recalculated after maintenance.
17. Service dates must be automatically recalculated after service.
18. Equipment ownership must remain separate from rental history.
19. Equipment can have many owners/renters historically but only one current owner/current rental state according to the configured ownership model.
20. Location history must never be overwritten; always append tracking records.

---

# 62. DEVELOPMENT APPROACH

Do not generate the entire application blindly in one step.

Develop in phases.

### Phase 1

- Laravel setup
- Database architecture
- Authentication
- Roles/permissions
- Base layout
- Security

### Phase 2

- Equipment
- Categories
- Images
- Documents
- Pricing
- Availability

### Phase 3

- Customer
- Owner
- Ownership
- Equipment listing

### Phase 4

- Booking
- Rental
- Phone booking
- Availability conflict prevention

### Phase 5

- Payments
- Invoices
- Deposits
- Refunds

### Phase 6

- Maintenance
- Service
- Inspection
- Damage

### Phase 7

- Location
- Tracking
- GPS API
- Tracking dashboard

### Phase 8

- Notifications
- Scheduler
- Queues

### Phase 9

- Reports
- Expenses
- Spare parts
- Analytics

### Phase 10

- REST API
- API authentication
- API documentation

### Phase 11

- Testing
- Security audit
- Performance optimization
- Production deployment preparation

---

# 63. CODING RULE

Before creating code:

1. Inspect the existing project structure.
2. Do not overwrite existing functionality unnecessarily.
3. Identify existing migrations/models/controllers/components.
4. Reuse existing code where appropriate.
5. Explain important architectural decisions briefly.
6. Create migrations before dependent models.
7. Create models and relationships.
8. Create Form Requests.
9. Create services for business logic.
10. Create policies/permissions.
11. Create controllers.
12. Create Blade UI.
13. Create AJAX functionality.
14. Create API endpoints.
15. Add tests.
16. Run migrations/tests where possible.
17. Fix errors before moving to the next phase.

---

# 64. UI QUALITY REQUIREMENT

The application should look like a **modern professional agricultural equipment rental SaaS**, not a basic Laravel CRUD project.

Design principles:

- Clean
- Professional
- Simple
- Fast
- Mobile-first
- Touch friendly
- Accessible
- Consistent
- Minimal unnecessary animations
- Clear status indicators
- Clear call-to-action buttons

Use agricultural/business-oriented visual hierarchy.

---

# 65. FINAL EXPECTATION

The final application must provide an end-to-end workflow:

**Equipment Registration**

→ Equipment Verification

→ Equipment Pricing

→ Equipment Availability

→ Customer Search

→ Equipment Details

→ Booking

→ Approval

→ Payment

→ Delivery

→ GPS/Location Tracking

→ Rental

→ Maintenance/Service Tracking

→ Return

→ Inspection

→ Damage Calculation

→ Final Invoice

→ Payment Settlement

→ Rental Completion

→ Review

→ Equipment Available Again

The same system must also support:

**Customer-owned Equipment**

→ Owner Verification

→ Rental Listing

→ Customer Booking

→ Rental

→ Tracking

→ Return

→ Owner Earnings

→ Maintenance

→ Rental History

---

# IMPORTANT

Build this as a **production-quality Laravel 12 application**, not as a demo.

Prioritize:

**Security + Database Integrity + Mobile Responsiveness + Performance + Maintainability + API Readiness + User Experience.**

Whenever there are multiple implementation choices, choose the solution that is:

1. Secure
2. Scalable
3. Maintainable
4. Laravel 12 compatible
5. API-friendly
6. Mobile-friendly
7. Suitable for real-world agricultural equipment rental businesses.

Do not skip database relationships, validation, authorization, transactions, indexes, error handling, or testing.