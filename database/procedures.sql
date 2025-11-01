-- STORED PROCEDURES FOR ALL MODULES
-- =====================================

-- 🔹 CONTACTPERSONEN
DROP PROCEDURE IF EXISTS sp_GetContactpersonen;
DELIMITER //
CREATE PROCEDURE sp_GetContactpersonen()
BEGIN
    SELECT * FROM contactpersonen ORDER BY id DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_CreateContactpersoon;
DELIMITER //
CREATE PROCEDURE sp_CreateContactpersoon(
    IN p_naam VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_telefoon VARCHAR(50)
)
BEGIN
    INSERT INTO contactpersonen (naam, email, telefoon)
    VALUES (p_naam, p_email, p_telefoon);
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_UpdateContactpersoon;
DELIMITER //
CREATE PROCEDURE sp_UpdateContactpersoon(
    IN p_id INT,
    IN p_naam VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_telefoon VARCHAR(50)
)
BEGIN
    UPDATE contactpersonen
    SET naam = p_naam,
        email = p_email,
        telefoon = p_telefoon
    WHERE id = p_id;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_DeleteContactpersoon;
DELIMITER //
CREATE PROCEDURE sp_DeleteContactpersoon(IN p_id INT)
BEGIN
    DELETE FROM contactpersonen WHERE id = p_id;
END //
DELIMITER ;

-- 🔹 KLANTEN
DROP PROCEDURE IF EXISTS sp_GetKlanten;
DELIMITER //
CREATE PROCEDURE sp_GetKlanten()
BEGIN
    SELECT * FROM klanten ORDER BY id DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_CreateKlant;
DELIMITER //
CREATE PROCEDURE sp_CreateKlant(
    IN p_naam VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    INSERT INTO klanten (naam, email)
    VALUES (p_naam, p_email);
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_UpdateKlant;
DELIMITER //
CREATE PROCEDURE sp_UpdateKlant(
    IN p_id INT,
    IN p_naam VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    UPDATE klanten
    SET naam = p_naam,
        email = p_email
    WHERE id = p_id;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_DeleteKlant;
DELIMITER //
CREATE PROCEDURE sp_DeleteKlant(IN p_id INT)
BEGIN
    DELETE FROM klanten WHERE id = p_id;
END //
DELIMITER ;

-- 🔹 LESSEN
DROP PROCEDURE IF EXISTS sp_GetLessen;
DELIMITER //
CREATE PROCEDURE sp_GetLessen()
BEGIN
    SELECT id, naam, DATE_FORMAT(datum, '%d-%m-%Y') AS datum, tijd, locatie
    FROM lessen ORDER BY id DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_CreateLes;
DELIMITER //
CREATE PROCEDURE sp_CreateLes(
    IN p_naam VARCHAR(255),
    IN p_datum DATE,
    IN p_tijd TIME,
    IN p_locatie VARCHAR(255)
)
BEGIN
    INSERT INTO lessen (naam, datum, tijd, locatie)
    VALUES (p_naam, p_datum, p_tijd, p_locatie);
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_UpdateLes;
DELIMITER //
CREATE PROCEDURE sp_UpdateLes(
    IN p_id INT,
    IN p_naam VARCHAR(255),
    IN p_datum DATE,
    IN p_tijd TIME,
    IN p_locatie VARCHAR(255)
)
BEGIN
    UPDATE lessen
    SET naam = p_naam,
        datum = p_datum,
        tijd = p_tijd,
        locatie = p_locatie
    WHERE id = p_id;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_DeleteLes;
DELIMITER //
CREATE PROCEDURE sp_DeleteLes(IN p_id INT)
BEGIN
    DELETE FROM lessen WHERE id = p_id;
END //
DELIMITER ;

-- 🔹 RESERVERINGEN
DROP PROCEDURE IF EXISTS sp_GetReserveringen;
DELIMITER //
CREATE PROCEDURE sp_GetReserveringen()
BEGIN
    SELECT r.id, k.naam AS klant_naam, l.naam AS les_naam,
           DATE_FORMAT(r.datum, '%d-%m-%Y') AS datum
    FROM reserveringen r
    JOIN klanten k ON r.klant_id = k.id
    JOIN lessen l ON r.les_id = l.id
    ORDER BY r.id DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_CreateReservering;
DELIMITER //
CREATE PROCEDURE sp_CreateReservering(
    IN p_klant_id INT,
    IN p_les_id INT,
    IN p_datum DATE
)
BEGIN
    INSERT INTO reserveringen (klant_id, les_id, datum)
    VALUES (p_klant_id, p_les_id, p_datum);
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_UpdateReservering;
DELIMITER //
CREATE PROCEDURE sp_UpdateReservering(
    IN p_id INT,
    IN p_klant_id INT,
    IN p_les_id INT,
    IN p_datum DATE
)
BEGIN
    UPDATE reserveringen
    SET klant_id = p_klant_id,
        les_id = p_les_id,
        datum = p_datum
    WHERE id = p_id;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_DeleteReservering;
DELIMITER //
CREATE PROCEDURE sp_DeleteReservering(IN p_id INT)
BEGIN
    DELETE FROM reserveringen WHERE id = p_id;
END //
DELIMITER ;