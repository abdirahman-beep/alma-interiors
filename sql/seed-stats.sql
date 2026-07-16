-- Seed site statistics for Alma Interiors About page
USE alma_interiors;

INSERT INTO site_stats (id, projects_completed, fabric_styles, hotel_office_clients, years_excellence)
VALUES (1, 300, 100, 30, 4)
ON DUPLICATE KEY UPDATE
    projects_completed = VALUES(projects_completed),
    fabric_styles = VALUES(fabric_styles),
    hotel_office_clients = VALUES(hotel_office_clients),
    years_excellence = VALUES(years_excellence);
