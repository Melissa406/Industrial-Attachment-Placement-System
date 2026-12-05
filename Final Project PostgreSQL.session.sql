/*
 CREATE TABLE applications(
 registration_number VARCHAR(20) PRIMARY KEY NOT NULL,
 first_name VARCHAR(50) NOT NULL,
 middle_name VARCHAR(50) NOT NULL,
 surname VARCHAR(50) NOT NULL,
 email VARCHAR(50) NOT NULL,
 phone VARCHAR(10) NOT NULL,
 institution_name VARCHAR(100) NOT NULL,
 department VARCHAR(50) NOT NULL,
 course_name VARCHAR(50),
 year_of_study INT NOT NULL,
 attachment_duration VARCHAR(20) NOT NULL,
 preferred_work_arrangement VARCHAR(50) NOT NULL,
 proficiency_level VARCHAR(50) NOT NULL,
 preferred_attachment_role VARCHAR(50) NOT NULL,
 cv_path TEXT NOT NULL,
 attachment_letter_path TEXT NOT NULL,
 submitted_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP
 );  
 
 
 CREATE TABLE applicant_skills(
 skill_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 registration_number VARCHAR(20) NOT NULL
 REFERENCES applications(registration_number)
 ON DELETE CASCADE,
 skill_name VARCHAR(100) NOT NULL
 ); 
 
 
 CREATE TABLE applicant_signup(
 username VARCHAR(100) Primary Key NOT NULL,
 password VARCHAR(255) NOT NULL
 );
 
 CREATE TABLE institutions(
 institution_id VARCHAR(7) PRIMARY KEY,
 name VARCHAR(100),
 industry VARCHAR(100),
 location VARCHAR(100),
 address VARCHAR(100),
 email VARCHAR(100),
 phone VARCHAR(15)
 );
 
 
 CREATE TABLE system_admin(
 username VARCHAR(100) PRIMARY KEY,
 password vARCHAR(100) NOT NULL,
 first_name VARCHAR(50) NOT NULL,
 surname VARCHAR(50) NOT NULL
 );
 
 CREATE TABLE universities(
 university_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 university_name VARCHAR(100) UNIQUE NOT NULL
 );  
 
 ALTER TABLE institutions
 ADD COLUMN status VARCHAR(10) NOT NULL DEFAULT 'Active'
 CHECK (status IN ('Active', 'Inactive'));
 
 CREATE TABLE organization_admin(
 username VARCHAR(100) PRIMARY KEY,
 password vARCHAR(100) NOT NULL,
 name VARCHAR(50) NOT NULL,
 institution_id VARCHAR(7) NOT NULL REFERENCES institutions(institution_id) ON DELETE CASCADE
 );
 
 CREATE TABLE complaints(
 complaint_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
 username VARCHAR(100) NOT NULL REFERENCES applicant_signup(username) ON DELETE CASCADE,
 complaint_title VARCHAR(150) NOT NULL,
 complaint_description TEXT NOT NULL,
 assigned_admin_username VARCHAR(100) REFERENCES system_admin(username) ON DELETE SET NULL,
 status VARCHAR(20) NOT NULL DEFAULT 'Pending'
 CHECK(status IN('Pending', 'In Progress', 'Resolved')),
 admin_feedback TEXT,
 submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 resolved_at TIMESTAMP
 );
 
 CREATE INDEX idx_complaints_username ON complaints(username);
 CREATE INDEX idx_complaints_admin_status ON complaints(assigned_admin_username, status);
 
 ALTER TABLE complaints
 ADD COLUMN complaint_category VARCHAR(50)
 NOT NULL DEFAULT 'Other';
 
 ALTER TABLE complaints
 ADD COLUMN student_viewed_at TIMESTAMP NULL;
 
 ALTER TABLE applicant_signup
 ADD COLUMN first_name VARCHAR(50) NOT NULL,
 ADD COLUMN surname VARCHAR(50) NOT NULL;
 
 CREATE TABLE important_dates (
 date_id SERIAL PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 description TEXT,
 event_date DATE NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 );
 
 ALTER TABLE complaints
 ADD COLUMN recipient_type VARCHAR(30) NOT NULL DEFAULT 'System Admin'
 CHECK (recipient_type IN ('System Admin', 'Organization Admin'));
 
 ALTER TABLE complaints
 ADD COLUMN institution_id VARCHAR(50)
 REFERENCES institutions(institution_id)
 ON DELETE SET NULL;
 
 ALTER TABLE complaints
 ADD COLUMN admin_viewed_at TIMESTAMP NULL;
 
 CREATE TABLE organization_application(
 organization_id SERIAL PRIMARY KEY,
 registration_number VARCHAR(20) NOT NULL REFERENCES applications(registration_number),
 institution_id VARCHAR(7) NOT NULL REFERENCES institutions(institution_id),
 application_status VARCHAR(10) NOT NULL DEFAULT 'pending',
 applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 reviewed_at TIMESTAMP,
 decision_reason TEXT,
 UNIQUE(registration_number, institution_id),
 );
 
 ALTER TABLE applications
 ADD COLUMN placement_confirmed BOOLEAN DEFAULT FALSE;
 
 CREATE TABLE student_placements(
 placement_id SERIAL PRIMARY KEY,
 registration_number VARCHAR(20) NOT NULL REFERENCES applications(registration_number),
 institution_id VARCHAR(7) NOT NULL REFERENCES institutions(institution_id),
 placement_status VARCHAR(20) DEFAULT 'Confirmed',
 confirmed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 
 CONSTRAINT chk_placement_status
 CHECK(placement_status IN ('Confirmed', 'Cancelled'))
 );
 
 ALTER TABLE organization_application
 ADD CONSTRAINT organization_application_status_check
 CHECK(application_status IN ('pending', 'approved', 'rejected', 'withdrawn'));
 
 CREATE TABLE application_settings (
 setting_id SMALLINT PRIMARY KEY DEFAULT 1,
 opening_date TIMESTAMP,
 closing_date TIMESTAMP NOT NULL,
 updated_by VARCHAR(100),
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 
 CONSTRAINT single_settings_record
 CHECK (setting_id = 1),
 
 CONSTRAINT valid_application_dates
 CHECK (
 opening_date IS NULL
 OR closing_date > opening_date
 ),
 
 CONSTRAINT admin_settings_fk
 FOREIGN KEY (updated_by)
 REFERENCES system_admin(username)
 );
 
 INSERT INTO application_settings(setting_id, closing_date) VALUES (1, '2026-11-23 22:00:00');
 
 CREATE TABLE application_rounds (
 round_id SERIAL PRIMARY KEY,
 registration_number VARCHAR(20) NOT NULL REFERENCES applications(registration_number),
 submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 );
 
 BEGIN;
 
 INSERT INTO application_rounds (
 registration_number,
 submitted_at
 )
 SELECT
 a.registration_number,
 COALESCE(a.submitted_at, CURRENT_TIMESTAMP)
 FROM applications a
 WHERE NOT EXISTS (
 SELECT 1
 FROM application_rounds ar
 WHERE ar.registration_number = a.registration_number
 );
 
 ALTER TABLE organization_application
 ADD COLUMN round_id INTEGER;
 
 UPDATE organization_application oa
 SET round_id = ar.round_id
 FROM application_rounds ar
 WHERE oa.registration_number = ar.registration_number;
 
 ALTER TABLE organization_application
 ALTER COLUMN round_id SET NOT NULL;
 
 ALTER TABLE organization_application
 ADD CONSTRAINT organization_application_round_id_fkey
 FOREIGN KEY (round_id)
 REFERENCES application_rounds(round_id);
 
 ALTER TABLE organization_application
 DROP CONSTRAINT organization_application_registration_number_institution_id_key;
 
 ALTER TABLE organization_application
 ADD CONSTRAINT organization_application_round_institution_key
 UNIQUE (round_id, institution_id);
 
 COMMIT;
 
ALTER TABLE applications
ADD COLUMN university_id INT;

ALTER TABLE applications
ADD CONSTRAINT fk_applications_university
FOREIGN KEY(university_id) REFERENCES universities(university_id);
*/
select * from organization_application
where registration_number = 'IN16/00090/23';