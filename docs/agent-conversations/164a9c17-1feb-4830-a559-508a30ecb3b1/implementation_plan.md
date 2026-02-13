# User Authentication & Job Application Plan

## Goal Description
Allow public users to register, log in, manage their profile, and apply for jobs with CV uploads.

## Proposed Changes

### 1. Authentication
- **Register Component**: `App\Livewire\Auth\Register`
    - Name, Email, Password, Confirm Password.
    - Route: `/register`
- **Login Redirect**: Update to redirect normal users to Home or User Dashboard, not Admin Dashboard.

### 2. Job Application Logic
- **Update JobIndex & MerchantDetail**:
    - Add "Apply Now" functionality.
    - If Guest: Redirect to Login/Register.
    - If User: Show Modal to upload CV.
- **Backend**:
    - Handle file upload (CV).
    - Create `JobApplication` record.

### 3. User Dashboard
- **Component**: `App\Livewire\User\Dashboard`
    - Route: `/user/dashboard`
    - List of applied jobs + status.

## Verification Plan
### Manual Verification
- Register a new user.
- Go to `/jobs`, click Apply.
- Upload dummy PDF.
- Verify entry in database and User Dashboard.
