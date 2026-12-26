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

INSERT INTO AddressType (address, city, country, postcode)
VALUES
    ('TBC', 'London', 'United Kingdom', 'TBC'),
    ('TBC', 'Paris', 'France', 'TBC'),
    ('TBC', 'New York', 'United States', 'TBC');

INSERT INTO Branch (branchName, addressId, attendanceCapacity)
VALUES
    ('London', 1, 800),
    ('Paris', 2, 750),
    ('New York', 3, 700);

INSERT INTO AuctionType (
    typeName,
    minimumValue,
    maximumValue,
    minimumLots,
    maximumLots
)
VALUES
    ('Standard Auction', 20000, NULL, 1, 90);