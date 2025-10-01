# Price Setting Feature Implementation

## Overview
Added a price setting feature for lawyers to set their consultation rates directly from their dashboard.

## Changes Made

### 1. Database Migration
- **File**: `database/migrations/2025_10_01_152300_add_price_to_users_table.php`
- Added `price` column to `users` table (stored in cents as unsigned integer)
- Column is nullable to allow lawyers to set it later

### 2. User Model Updates
- **File**: `app/Models/User.php`
- Added `price` to `$fillable` array
- Added `isLawyer()` helper method to check if user is a lawyer
- Added `getPriceInEurosAttribute()` accessor to convert cents to euros for display

### 3. Controller Updates
- **File**: `app/Http/Controllers/LawyerDashboardController.php`
- Added `updatePrice()` method to handle price updates
- Validates price input (numeric, min: 0, max: 9999.99)
- Stores price in cents (multiplies by 100)

### 4. Route Addition
- **File**: `routes/web.php`
- Added `PUT /avocat/price` route for updating lawyer's price
- Route name: `lawyer.price.update`

### 5. Dashboard View Updates
- **File**: `resources/views/lawyer/dashboard.blade.php`
- Added price settings section at the top of the dashboard
- Shows current price if set
- Shows warning if price is not set
- Form includes validation and proper formatting

### 6. Payment Controller Updates
- **File**: `app/Http/Controllers/PaymentController.php`
- Updated to use price directly from database (already in cents)
- Removed double conversion (was multiplying by 100 twice)

### 7. Appointment Show View Updates
- **File**: `resources/views/appointments/show.blade.php`
- Updated to display price correctly (dividing by 100 to show euros)

## How It Works

1. **Lawyer logs in** and goes to their dashboard
2. **Price section** is displayed at the top with a form
3. **Lawyer enters price** in euros (e.g., 100.00)
4. **Price is stored** in database as cents (10000)
5. **When displayed**, price is converted back to euros (100.00 €)
6. **Payment button** on appointment page shows correct price
7. **Stripe checkout** receives correct amount in cents

## Benefits

- **No floating-point issues**: Storing in cents avoids decimal precision problems
- **Easy to update**: Lawyers can change their price anytime
- **Clear UI**: Shows current price and warning if not set
- **Validation**: Ensures price is valid (numeric, positive, reasonable range)

## Testing Steps

1. Log in as a lawyer (role: 'avocat')
2. Go to dashboard (`/avocat/dashboard`)
3. See the "Tarif de Consultation" section
4. Enter a price (e.g., 150.00)
5. Click "Enregistrer"
6. Verify success message appears
7. Check that current price is displayed
8. Create an appointment as a client
9. Verify payment button shows correct price
10. Test Stripe payment flow

## Database Schema

```sql
ALTER TABLE users ADD COLUMN price INT UNSIGNED NULL COMMENT 'Price in cents';
```

## Important Notes

- Price is stored in **cents** (integer) to avoid floating-point precision issues
- Price is displayed in **euros** (decimal) for user-friendly interface
- All price conversions are done consistently throughout the application
- Validation ensures price is between 0 and 9999.99 euros
