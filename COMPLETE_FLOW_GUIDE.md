# Farmers Insurance System - Complete Flow Guide

## 🌾 Complete User Flow

### Step 1: Registration & Login
1. **Sign Up** → `farmers_singup.php`
   - Farmer registers with personal details
   - After registration → automatically redirected to login page
   
2. **Login** → `login.php`
   - Farmer logs in using contact number
   - Session is created
   - Redirected to dashboard

---

### Step 2: Add Farm Details → `farm.php`
After logging in, the farmer adds their farm information:
- Farm Name (e.g., "San Jose Rice Farm")
- Location (complete address)
- Total Area (in hectares)
- Farm Type (Rice Farming, Corn Farming, etc.)

**Database:** Stores in `farms` table

---

### Step 3: Record Rice Crops → `crop.php`
Farmer records their rice crops:
- Select their farm from dropdown
- Crop Name (e.g., "Rice Variety NSIC Rc222")
- Crop Type (Rice, Corn, Vegetables, etc.)
- Planting Date
- Expected Harvest Date
- Area Planted (hectares)

**Database:** Stores in `crops` table with status tracking

---

### Step 4: Get Insurance from Agent → `policy.php`
Farmer applies for crop insurance:
- Select Insurance Type (Crop Insurance - Rice, etc.)
- Coverage Amount (₱)
- Monthly Premium (₱)
- Policy Start and End Dates
- Insurance Agent Name
- System generates unique Policy Number automatically

**Database:** Stores in `policies` table with status (pending/active/expired)

---

### Step 5: Pay Monthly Premiums → `payment.php`
Farmer makes monthly insurance payments:
- Select active policy
- Enter payment amount
- Choose payment method (GCash, PayMaya, Bank Transfer, etc.)
- Reference number (auto-generated if not provided)
- Payment date recorded

**Database:** Stores in `payments` table with payment status

---

### Step 6: Typhoon Damages Crops
When a typhoon or natural disaster occurs:
- Farmer's crops are damaged
- Farmer can update crop status to "damaged"
- Prepare to file insurance claim

---

### Step 7: File Insurance Claim → `claim.php`
Farmer files an insurance claim:
- Select affected policy
- Select damaged crop (optional)
- Choose damage type (Typhoon, Flood, Drought, etc.)
- Provide detailed description of damage
- Enter estimated monetary loss (₱)
- Claim is submitted for review

**Database:** Stores in `claims` table with status tracking

---

### Step 8: Claim Processing
Insurance company/agent processes the claim:
- Claim status changes: Submitted → Under Review → Approved/Rejected
- Adjuster notes added
- If approved: Approved amount set
- If paid: Status changes to "paid"
- Farmer can track claim status in real-time

---

## 📊 Database Structure

### Tables Created:
1. **farmers** - User information
2. **farms** - Farm details and location
3. **crops** - Crop records with growth stages
4. **policies** - Insurance policies
5. **payments** - Payment history
6. **claims** - Insurance claims
7. **admins** - Administrator accounts

---

## 🚀 Setup Instructions

### 1. Database Setup
Run this in your browser:
```
http://localhost/farmers/setup_db.php
```

Or via MySQL command line:
```bash
mysql -u root -p < database_setup.sql
```

### 2. Access the Application
Start at:
```
http://localhost/farmers/index.html
```

### 3. User Flow
1. Click "FARMER PORTAL" on home page
2. Register as a new farmer
3. Login with your contact number
4. Follow the complete flow from dashboard

---

## 🎯 Features by Page

### Dashboard (`dashboard.php`)
- Statistics overview (farms, crops, policies, claims count)
- Quick access cards to all features
- Flash messages for user feedback
- Navigation menu

### Farm Management (`farm.php`)
- Add new farms
- View all registered farms
- Link to crop recording

### Crop Recording (`crop.php`)
- Record crops for each farm
- Track planting and harvest dates
- Monitor crop status

### Insurance Policies (`policy.php`)
- Apply for crop insurance
- View policy details
- Generate unique policy numbers
- Track policy status

### Payments (`payment.php`)
- Make monthly premium payments
- View payment history
- Multiple payment methods
- Auto-generate reference numbers

### Claims (`claim.php`)
- File crop damage claims
- Track claim status
- View adjuster notes
- Monitor approved amounts

---

## 💡 Key Features

✅ **Complete Authentication** - Signup → Login → Dashboard flow
✅ **Session Management** - Secure user sessions
✅ **Database Integration** - Full MySQL database with relationships
✅ **Flash Messages** - User feedback across pages
✅ **Form Validation** - Client and server-side validation
✅ **Status Tracking** - Real-time status updates
✅ **Responsive Design** - Works on all devices
✅ **Security** - SQL injection prevention, XSS protection
✅ **Auto-generation** - Policy numbers, reference numbers
✅ **Complete Flow** - From registration to claim processing

---

## 🔄 User Journey Example

**Meet Juan, a Rice Farmer:**

1. **Monday Morning**: Juan registers on the system with his details
2. **Monday Afternoon**: He logs in and adds his 5-hectare rice farm in Nueva Ecija
3. **Tuesday**: Juan records his newly planted NSIC Rc222 rice variety
4. **Wednesday**: He gets crop insurance from Agent Maria for ₱100,000 coverage
5. **Monthly**: Juan pays his ₱2,500 premium through GCash
6. **Typhoon Season**: A typhoon damages 60% of his crop
7. **Next Day**: Juan files a claim for ₱60,000 loss
8. **Within a Week**: Claim is reviewed, approved, and processed
9. **Result**: Juan receives compensation and can replant his farm

---

## 📞 Support

For technical support or questions about the system, contact your system administrator.

---

**Built with PHP, MySQL, HTML, CSS**
**Farmers Insurance System © 2026**
