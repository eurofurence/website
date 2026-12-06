<?php
    $frontmatter["title"] = "Scandic Hamburg Emporio";
    $frontmatter["price"] = "240";
    $frontmatter["metaprice"] = "240";
    $frontmatter['distance'] = "750";
    $frontmatter['badge'] = "";
    $frontmatter["breakfast"] = true;
    $frontmatter["email"] = "";
    $frontmatter["code"] = "";
    $frontmatter["directhref"] = "https://www.scandichotels.com/en/hotelreservation/select-rate?room%5B0%5D.adults=2&fromdate=2027-08-16&todate=2027-08-18&hotel=550&bookingCode=BABR140827";
?>

You should have been directed directly to the hotel booking site. Hmm. Click the following link to get there:<br />
<a href="<?= $frontmatter["directhref"] ?>" target="_blank"><?= $frontmatter["directhref"] ?></a>
