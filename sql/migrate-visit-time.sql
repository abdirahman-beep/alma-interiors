-- Add preferred site visit time to contact submissions
USE alma_interiors;

ALTER TABLE contact_submissions
ADD COLUMN IF NOT EXISTS visit_time VARCHAR(20) DEFAULT NULL AFTER service_needed;
