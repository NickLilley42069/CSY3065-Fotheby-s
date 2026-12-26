INSERT INTO Category (categoryName)
VALUES
    ('Paintings'),
    ('Drawings'),
    ('Photographic Images'),
    ('Sculptures'),
    ('Carvings');

INSERT INTO SessionType (sessionName, startTime, endTime)
VALUES
    ('Morning', '09:00:00', '12:00:00'),
    ('Afternoon', '14:00:00', '17:00:00'),
    ('Evening', '19:00:00', '22:00:00');

INSERT INTO ClientType (isBuyer, isSeller)
VALUES
    (TRUE, FALSE),
    (FALSE, TRUE),
    (TRUE, TRUE);

