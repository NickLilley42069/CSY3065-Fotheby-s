<?php

// Automatically marks finished auctions as completed
function completeAuctions($pdo) {

    $sql = "UPDATE Auction
            INNER JOIN SessionType
                ON Auction.sessionTypeId = SessionType.sessionTypeId
            SET Auction.auctionStatus = 'Completed'
            WHERE Auction.auctionStatus = 'Published'
            AND TIMESTAMP(Auction.auctionDate, SessionType.endTime) <= NOW()";

    $pdo->exec($sql);
}