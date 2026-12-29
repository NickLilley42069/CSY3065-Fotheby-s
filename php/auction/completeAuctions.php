<?php

function completeAuctions(PDO $pdo): void
{
    $sql = "UPDATE Auction
            INNER JOIN SessionType
                ON Auction.sessionTypeId = SessionType.sessionTypeId
            SET Auction.auctionStatus = 'Completed'
            WHERE Auction.auctionStatus = 'Published'
            AND TIMESTAMP(
                Auction.auctionDate,
                SessionType.endTime
            ) <= NOW()";

    $pdo->exec($sql);
}