CREATE DATABASE IF NOT EXISTS fothebys;
USE fothebys;

CREATE TABLE IF NOT EXISTS AuctionType (
    auctionTypeId INT  AUTO_INCREMENT PRIMARY KEY,
    typeName VARCHAR(100) NOT NULL,
    minimumValue DECIMAL(15,2) NOT NULL,
    maximumValue DECIMAL(15,2),
    minimumLots INT  NOT NULL,
    maximumLots INT  NOT NULL
);

CREATE TABLE IF NOT EXISTS SessionType (
    sessionTypeId INT  AUTO_INCREMENT PRIMARY KEY,
    sessionName VARCHAR(100) NOT NULL,
    startTime TIME NOT NULL,
    endTime TIME NOT NULL
);

CREATE TABLE IF NOT EXISTS AddressType (
    addressId INT  AUTO_INCREMENT PRIMARY KEY,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    postcode VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS Branch (
    branchId INT  AUTO_INCREMENT PRIMARY KEY,
    branchName VARCHAR(100) NOT NULL,
    addressId INT  NOT NULL,
    attendanceCapacity INT  NOT NULL,
    FOREIGN KEY (addressId) REFERENCES AddressType(addressId)
);

CREATE TABLE IF NOT EXISTS Category (
    categoryId INT  AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS ClientType (
    clientTypeId INT AUTO_INCREMENT PRIMARY KEY,
    isBuyer BOOLEAN NOT NULL DEFAULT FALSE,
    isSeller BOOLEAN NOT NULL DEFAULT FALSE,
    UNIQUE (isBuyer, isSeller)
);

CREATE TABLE IF NOT EXISTS Admin (
    adminId INT  AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    adminRole VARCHAR(50) NOT NULL,
    accountStatus VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS Client (
    clientId INT  AUTO_INCREMENT PRIMARY KEY,
    clientReference VARCHAR(50) NOT NULL UNIQUE,
    clientTitle VARCHAR(20),
    clientFirstName VARCHAR(100) NOT NULL,
    clientLastName VARCHAR(100) NOT NULL,
    addressId INT  NOT NULL,
    clientTypeId INT  NOT NULL,
    displayName VARCHAR(100) NOT NULL,
    passwordHash VARCHAR(255) NOT NULL,
    FOREIGN KEY (addressId) REFERENCES AddressType(addressId),
    FOREIGN KEY (clientTypeId) REFERENCES ClientType(clientTypeId)
);

CREATE TABLE IF NOT EXISTS ClientStatus (
    clientStatusId INT AUTO_INCREMENT PRIMARY KEY,
    clientId INT  NOT NULL UNIQUE,
    buyerApproved BOOLEAN NOT NULL DEFAULT FALSE,
    sellerApproved BOOLEAN NOT NULL DEFAULT FALSE,
    identityVerified BOOLEAN NOT NULL DEFAULT FALSE,
    registrationDate DATE NOT NULL,
    accountStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (clientId) REFERENCES Client(clientId)
);

CREATE TABLE IF NOT EXISTS Auction (
    auctionId INT AUTO_INCREMENT PRIMARY KEY,
    auctionTypeId INT  NOT NULL,
    branchId INT NOT NULL,
    sessionTypeId INT NOT NULL,
    auctionName VARCHAR(200) NOT NULL,
    categoryId INT NOT NULL,
    auctionDescription TEXT,
    auctionDate DATE NOT NULL,
    auctionStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (auctionTypeId) REFERENCES AuctionType(auctionTypeId),
    FOREIGN KEY (branchId) REFERENCES Branch(branchId),
    FOREIGN KEY (sessionTypeId) REFERENCES SessionType(sessionTypeId),
    FOREIGN KEY (categoryId) REFERENCES Category(categoryId)
);

CREATE TABLE IF NOT EXISTS Item (
    itemId INT  AUTO_INCREMENT PRIMARY KEY,
    categoryId INT  NOT NULL,
    clientId INT  NOT NULL,
    itemReference VARCHAR(50) NOT NULL UNIQUE,
    itemTitle VARCHAR(200) NOT NULL,
    artistName VARCHAR(200),
    itemPeriod VARCHAR(100),
    itemDescription TEXT,
    itemCondition TEXT,
    itemProvenance TEXT,
    itemAuthenticity TEXT,
    FOREIGN KEY (categoryId) REFERENCES Category(categoryId),
    FOREIGN KEY (clientId) REFERENCES Client(clientId),
); 

CREATE TABLE IF NOT EXISTS ItemMetrics (
    itemMetricsId INT  AUTO_INCREMENT PRIMARY KEY,
    itemId INT  NOT NULL UNIQUE,
    itemHeight DECIMAL(12,3),
    itemWidth DECIMAL(12,3),
    itemDepth DECIMAL(12,3),
    itemWeight DECIMAL(12,3),
    itemMedium VARCHAR(150),
    itemMaterial VARCHAR(150),
    itemFrame VARCHAR(150),
    FOREIGN KEY (itemId) REFERENCES Item(itemId)
);

CREATE TABLE IF NOT EXISTS ItemImage (
    itemImageId INT  AUTO_INCREMENT PRIMARY KEY,
    itemId INT  NOT NULL,
    imagePath VARCHAR(1024) NOT NULL,
    isPrimary BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (itemId) REFERENCES Item(itemId)
);

CREATE TABLE IF NOT EXISTS Lot (
    lotId INT  AUTO_INCREMENT PRIMARY KEY,
    auctionId INT  NOT NULL,
    itemId INT  NOT NULL,
    lotNumber INT  NOT NULL,
    lowerEstimate DECIMAL(15,2) NOT NULL,
    upperEstimate DECIMAL(15,2) NOT NULL,
    reservePrice DECIMAL(15,2) NOT NULL,
    lotStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (auctionId) REFERENCES Auction(auctionId),
    FOREIGN KEY (itemId) REFERENCES Item(itemId)
);

CREATE TABLE IF NOT EXISTS Booking (
    bookingId INT  AUTO_INCREMENT PRIMARY KEY,
    clientId INT  NOT NULL,
    auctionId INT  NOT NULL,
    numberOfSeats INT  NOT NULL,
    bookingDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    bookingStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (clientId) REFERENCES Client(clientId),
    FOREIGN KEY (auctionId) REFERENCES Auction(auctionId)
);

CREATE TABLE IF NOT EXISTS ItemInterest (
    itemInterestId INT  AUTO_INCREMENT PRIMARY KEY,
    bookingId INT  NOT NULL,
    lotId INT  NOT NULL,
    dateRegistered DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bookingId) REFERENCES Booking(bookingId),
    FOREIGN KEY (lotId) REFERENCES Lot(lotId)
);

CREATE TABLE IF NOT EXISTS SellerEnquiry (
    enquiryId INT  AUTO_INCREMENT PRIMARY KEY,
    clientId INT ,
    categoryId INT  NOT NULL,
    sellerFirstName VARCHAR(100) NOT NULL,
    sellerLastName VARCHAR(100) NOT NULL,
    itemName VARCHAR(200) NOT NULL,
    artistName VARCHAR(200),
    itemDescription TEXT NOT NULL,
    itemProvenance TEXT,
    estimatedValue DECIMAL(15,2),
    submissionDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    enquiryStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (clientId) REFERENCES Client(clientId),
    FOREIGN KEY (categoryId) REFERENCES Category(categoryId)
);

CREATE TABLE IF NOT EXISTS ContactType (
    contactTypeId INT  AUTO_INCREMENT PRIMARY KEY,
    branchId INT ,
    clientId INT ,
    enquiryId INT ,
    email VARCHAR(254),
    phoneNumber VARCHAR(40),
    FOREIGN KEY (branchId) REFERENCES Branch(branchId),
    FOREIGN KEY (clientId) REFERENCES Client(clientId),
    FOREIGN KEY (enquiryId) REFERENCES SellerEnquiry(enquiryId)
);


CREATE TABLE IF NOT EXISTS EnquiryImage (
    enquiryImageId INT  AUTO_INCREMENT PRIMARY KEY,
    enquiryId INT  NOT NULL,
    imagePath VARCHAR(1024) NOT NULL,
    FOREIGN KEY (enquiryId) REFERENCES SellerEnquiry(enquiryId)
);

CREATE TABLE IF NOT EXISTS EnquiryResponse (
    responseId INT  AUTO_INCREMENT PRIMARY KEY,
    enquiryId INT  NOT NULL,
    adminId INT  NOT NULL,
    responseMessage TEXT NOT NULL,
    responseDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enquiryId) REFERENCES SellerEnquiry(enquiryId),
    FOREIGN KEY (adminId) REFERENCES Admin(adminId)
);

CREATE TABLE IF NOT EXISTS ValuationMeeting (
    meetingId INT  AUTO_INCREMENT PRIMARY KEY,
    enquiryId INT  NOT NULL,
    adminId INT  NOT NULL,
    meetingDate DATE NOT NULL,
    meetingTime TIME NOT NULL,
    meetingLocation VARCHAR(255) NOT NULL,
    meetingStatus VARCHAR(50) NOT NULL,
    FOREIGN KEY (enquiryId) REFERENCES SellerEnquiry(enquiryId),
    FOREIGN KEY (adminId) REFERENCES Admin(adminId)
);

CREATE TABLE IF NOT EXISTS ClientAgreement (
    agreementId INT  AUTO_INCREMENT PRIMARY KEY,
    clientId INT  NOT NULL,
    itemId INT  NOT NULL,
    agreementDate DATE NOT NULL,
    agreementStatus VARCHAR(50) NOT NULL,
    agreementDocument VARCHAR(1024),
    FOREIGN KEY (clientId) REFERENCES Client(clientId),
    FOREIGN KEY (itemId) REFERENCES Item(itemId)
);

CREATE TABLE IF NOT EXISTS Invoice (
    invoiceId INT  AUTO_INCREMENT PRIMARY KEY,
    lotId INT  NOT NULL,
    clientId INT  NOT NULL,
    invoiceType VARCHAR(50) NOT NULL,
    invoiceAmount DECIMAL(15,2) NOT NULL,
    issueDate DATE NOT NULL,
    dueDate DATE NOT NULL,
    paymentType VARCHAR(50),
    paymentStatus VARCHAR(50) NOT NULL,
    paymentReference VARCHAR(150),
    paymentDate DATE,
    FOREIGN KEY (lotId) REFERENCES Lot(lotId),
    FOREIGN KEY (clientId) REFERENCES Client(clientId)
);