## Lavick HMS - Hospital Management System Documentation

### Installation & Setup

1. **Database Migrations**
   - All migrations are located in `database/migrations/`
   - Run: `php artisan migrate`

2. **Seed Test Data**
   - Run: `php artisan db:seed`

3. **Permissions (Optional - requires Spatie)**
   - Run: `php artisan db:seed --class=PermissionsSeeder`

### Project Structure

#### Database Migrations
- `create_departments_table.php` - Hospital departments
- `create_doctors_table.php` - Doctor information and specializations
- `create_wards_table.php` - Hospital wards
- `create_beds_table.php` - Individual beds in wards
- `create_patients_table.php` - Patient demographics and contact info
- `create_patient_vitals_table.php` - Vital signs recordings with BMI calculation
- `create_medical_histories_table.php` - Allergies, chronic conditions, surgeries, family history
- `create_appointments_table.php` - Appointment scheduling and management
- `create_visits_table.php` - Patient visits (inpatient/outpatient/emergency)
- `create_electronic_health_records_table.php` - Clinical notes and records

#### Models (app/Models/)
- **Patient** - Main patient model with relationships to all patient-related data
  - Accessors: `full_name`, `age`
  - Scopes: `active()`, `byStatus()`, `byGender()`, `byDateRange()`, `search()`
  - Auto-generates unique patient ID: MED-XXXXX

- **PatientVital** - Vital signs management
  - Auto-calculates BMI from height/weight
  - Scopes: `recent()`, `forPatient()`, `byDateRange()`

- **MedicalHistory** - Chronic conditions, allergies, surgeries, family history
  - Scopes: `active()`, `byType()`, `allergies()`, `chronicConditions()`

- **Appointment** - Appointment scheduling
  - Auto-generates unique appointment number: APT-XXXXX
  - Scopes: `upcoming()`, `today()`, `byStatus()`, `forDoctor()`, `forPatient()`

- **Visit** - Inpatient/Outpatient/Emergency visits
  - Auto-generates unique visit number: VST-XXXXX
  - Accessors: `length_of_stay`
  - Scopes: `active()`, `inpatient()`, `outpatient()`, `forPatient()`, `forDoctor()`

- **Department** - Hospital departments
  - Scopes: `active()`, `search()`

- **Doctor** - Doctor information
  - Stores specialization, license, consultation fee
  - Scopes: `active()`, `bySpecialization()`, `search()`

- **Ward** - Hospital wards
  - Accessors: `occupied_beds`, `occupancy_percentage`
  - Scopes: `forDepartment()`, `byType()`, `withAvailableBeds()`

- **Bed** - Individual beds in wards
  - Accessors: `full_identifier`
  - Scopes: `available()`, `occupied()`, `forWard()`, `byStatus()`

#### Livewire Components

**Patient Management** (app/Livewire/Patient/)
- `PatientIndex` - DataTable with search, filters, pagination
- `PatientCreate` - Multi-step form (Personal → Contact → Medical History → Review)
- `PatientShow` - Detailed patient view with tabbed interface
- `PatientEdit` - Edit patient information
- `VitalsRecorder` - Quick vitals entry with auto BMI calculation

**Appointments** (app/Livewire/Appointment/)
- `AppointmentIndex` - List view with status and type filters
- `AppointmentScheduler` - Booking form with doctor availability
- `AppointmentCalendar` - Full calendar view with month navigation

**EHR** (app/Livewire/EHR/)
- `HealthRecordForm` - Rich clinical notes entry
- `HealthRecordTimeline` - Chronological health records display

**Dashboard** (app/Livewire/Dashboard/)
- `TodaysAppointments` - Today's scheduled appointments
- `PatientStatistics` - Patient counts and gender breakdown
- `DepartmentOccupancy` - Ward and bed occupancy rates
- `RecentPatients` - Newly registered patients

#### Blade Views (resources/views/livewire/)
- Located in subdirectories matching component names
- Tailwind CSS styling with Luvi UI components
- Responsive design patterns

#### Routes (routes/web.php)
```
/patients                  - Patient list
/patients/create          - Create new patient
/patients/{patient}       - View patient details
/patients/{patient}/edit  - Edit patient

/appointments             - Appointment list
/appointments/create      - Schedule appointment
/appointments/calendar    - Calendar view

/ehr                      - Electronic health records

/dashboard               - Dashboard with widgets
```

### Key Features

#### Patient Management
- Auto-generated unique patient IDs (MED-XXXXX)
- Complete patient demographics
- Emergency contact information
- Profile photo support
- Soft deletes for data retention
- Status tracking (active/inactive/deceased)

#### Vital Signs
- Blood pressure (systolic/diastolic)
- Pulse rate, temperature, respiratory rate
- Oxygen saturation levels
- Weight and height with auto BMI calculation
- Recorded by user tracking
- Visit association

#### Medical History
- Allergy tracking with severity levels
- Chronic condition management
- Surgical history
- Family history tracking
- Active/Inactive status

#### Appointments
- Auto-generated appointment numbers (APT-XXXXX)
- Doctor availability management
- Department-based scheduling
- Multiple appointment types (consultation, follow-up, emergency, procedure)
- Status tracking (scheduled, confirmed, in-progress, completed, cancelled, no-show)

#### Electronic Health Records
- Chief complaint documentation
- Present illness history
- Physical examination notes
- Diagnosis recording
- Treatment plan management
- Doctor notes
- File attachment support (JSON)
- Visit association

#### Ward & Bed Management
- Ward categorization (general, private, ICU, emergency)
- Real-time bed occupancy tracking
- Occupancy percentage calculations
- Daily rates per ward

### Permissions Framework
The system includes permission definitions for Spatie Laravel Permissions:
- `patients.*` - Patient management permissions
- `appointments.*` - Appointment management
- `ehr.*` - Electronic health records
- `vitals.*` - Vital signs management
- `wards.*`, `beds.*` - Ward/bed management
- `reports.*` - Reporting permissions
- `admin.*` - Admin access control

### Database Design Highlights

1. **Relationships**
   - Proper foreign key constraints with cascading
   - Soft deletes on sensitive tables
   - User audit trails (created_by)

2. **Scalability**
   - Indexed fields for common queries
   - JSON fields for flexible data (JSON arrays/objects)
   - Proper data types for storage efficiency

3. **Data Integrity**
   - Unique constraints (patient_id, national_id, appointment_number, etc.)
   - Timestamp tracking (created_at, updated_at)
   - Status enums for consistency

### Usage Examples

#### Creating a Patient
```php
$patient = Patient::create([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'date_of_birth' => '1990-01-01',
    'gender' => 'male',
    'national_id' => '00000000',
    'phone' => '+254712345678',
    'created_by' => auth()->id(),
]);
// Patient ID auto-generated: MED-00001
```

#### Recording Vitals
```php
$vital = PatientVital::create([
    'patient_id' => $patient->id,
    'blood_pressure_systolic' => 120,
    'blood_pressure_diastolic' => 80,
    'pulse_rate' => 72,
    'temperature' => 37.0,
    'weight' => 70,
    'height' => 175,
    'recorded_by' => auth()->id(),
    'recorded_at' => now(),
]);
// BMI auto-calculated: ~22.86
```

#### Querying Patients
```php
// Get active patients
$active = Patient::active()->get();

// Search patients
$results = Patient::search('john')->get();

// Filter by date range
$newPatients = Patient::byDateRange('2024-01-01', '2024-12-31')->get();

// Filter by gender
$males = Patient::byGender('male')->get();
```

### Next Steps

1. **Install Dependencies**
   - Livewire: `composer require livewire/livewire`
   - Tailwind: Follow official installation
   - Optional: Spatie Permissions for advanced access control

2. **Configure Email** (for appointment notifications)
   - Set up `MAIL_*` environment variables

3. **File Storage** (for patient photos)
   - Configure local/cloud storage in `config/filesystems.php`

4. **Customize Styling**
   - Modify Tailwind colors in `tailwind.config.js`
   - Add brand colors and logo

5. **Add Notifications**
   - Implement appointment reminder notifications
   - Patient status update notifications

### Support & Extensions

This foundation supports:
- Multi-user access with role-based permissions
- Real-time data updates with Livewire
- Responsive design for desktop and mobile
- Data export functionality (easily added)
- Advanced reporting (extensible query system)
- SMS/Email notifications (integrate with services)
- Multi-language support (add i18n)

---

**Created:** January 2026
**Version:** 1.0.0
**License:** MIT
