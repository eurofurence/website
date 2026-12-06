<?php
    $frontmatter["title"] = "Radisson Blu<br />&nbsp;";
    $frontmatter["price"] = "307&ndash;337";
    $frontmatter["metaprice"] = "307";
    $frontmatter['distance'] = "0";
    $frontmatter['badge'] = "";
    $frontmatter["breakfast"] = true;
    $frontmatter["email"] = "";
    $frontmatter["code"] = "";
    $frontmatter["directhref"] = "https://www.radissonhotels.com/en-us/booking/room-display?hotelCode=DEHAM1&checkInDate=2027-08-14&checkOutDate=2027-08-23&adults%5B%5D=2&children%5B%5D=0&aoc%5B%5D=&searchType=pac&promotionCode=RBEF31&voucher=&brands=&brandFirst=&so=&usePoints=false";
?>

You should have been directed directly to the hotel booking site. Hmm. Click the following link to get there:<br />
<a href="<?= $frontmatter["directhref"] ?>" target="_blank"><?= $frontmatter["directhref"] ?></a>
