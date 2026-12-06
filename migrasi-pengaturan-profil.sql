USE absensi;

ALTER TABLE admin_users
    ADD COLUMN job_title VARCHAR(80) NOT NULL DEFAULT '' AFTER display_name,
    ADD COLUMN profile_photo VARCHAR(48) NULL AFTER job_title;
