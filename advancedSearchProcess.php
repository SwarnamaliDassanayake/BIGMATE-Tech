<?php

include "connection.php";

$text = $_POST["text"];
$category = $_POST["category"];
$developer = $_POST["developer"];
$datefrom = $_POST["datefrom"];
$dateto = $_POST["dateto"];
$theme = $_POST["theme"];
$color = $_POST["color"];
$pricefrom = $_POST["pricefrom"];
$priceto = $_POST["priceto"];
$sort = $_POST["sort"];


$query = "SELECT * FROM `product` 
INNER JOIN `product_has_colour` ON `product`.`id` = `product_has_colour`.`product_id` 
WHERE 1=1";

if (!empty($text)) {
    $query .= " AND `title` LIKE '%" . $text . "%'";
}

if ($category != 0) {
    $query .= " AND `category_id`='" . $category . "'";
}

if ($developer != 0) {
    $query .= " AND `user_email`='" . $developer . "'";
}

if ($theme != 0) {
    $query .= " AND `theme_id`='" . $theme . "'";
}

if ($color != 0) {
    $query .= " AND `colour_id`='" . $color . "'";
}

if (!empty($datefrom) && !empty($dateto)) {
    $query .= " AND `released_date` BETWEEN '" . $datefrom . "' AND '" . $dateto . "'";
}

if (!empty($pricefrom) && !empty($priceto)) {
    $query .= " AND `price` BETWEEN '" . $pricefrom . "' AND '" . $priceto . "'";
} elseif (!empty($pricefrom)) {
    $query .= " AND `price` >= '" . $pricefrom . "'";
} elseif (!empty($priceto)) {
    $query .= " AND `price` <= '" . $priceto . "'";
}

if ($sort == 1) {
    $query .= " ORDER BY `price` ASC";
}

$pageno = isset($_POST["page"]) && !empty($_POST["page"]) ? $_POST["page"] : 1;

$product_rs = Database::search($query);
$product_num = $product_rs->num_rows;

$results_per_page = 6;
$number_of_pages = ceil($product_num / $results_per_page);

$page_results = ($pageno - 1) * $results_per_page;
$selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results);

$selected_num = $selected_rs->num_rows;
for ($x = 0; $x < $selected_num; $x++) {
    $selected_data = $selected_rs->fetch_assoc();
    ?>
    <div class="offset-md-1 col-12 col-md-3">
        <div class="row">

            <?php
            $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id`='" . $selected_data["id"] . "'");
            $img_data = $img_rs->fetch_assoc();

            //search product from product_has_colour
            $colour_rs = Database::search("SELECT * FROM `product_has_colour` 
            INNER JOIN `theme` ON product_has_colour.theme_id=theme.id 
            INNER JOIN `colour` ON product_has_colour.colour_id=colour.id 
            WHERE `product_id`='" . $selected_data["id"] . "'");
            $colour_data = $colour_rs->fetch_assoc();

            ?>

            <div class="card col-6 col-md-2 mt-3 mb-3 mx-auto" style="width: 18rem; background-color:#ade0f3;">
                <img src="<?php echo $img_data["path"]; ?>" class="card-img-top img-thumbnail mt-2"
                    style="height: 180px;" />
                <div class="card-body ms-0 m-0 text-center">
                    <h5 class="card-title fw-bold fs-6 text-dark"><?php echo $selected_data["title"]; ?></h5>
                    <span class="badge text-bg-info">
                        <?php echo $selected_data["version"]; ?></span><br /><br />
                    <span class="card-text text-black-50 mb-1 fst-italic">Colour Theme :
                        <?php echo $colour_data["name"]; ?>&nbsp;</span>&nbsp;
                    <br />
                    <span class="card-text text-black-50 mb-1 fst-italic">Colour :
                        <?php echo $colour_data["colour"]; ?>&nbsp;</span>&nbsp;
                    <br />
                    <span class="card-text text-primary">$
                        <?php echo $selected_data["price"]; ?> .00</span><br />
                    <span class="card-text text-success fw-bold">by&nbsp;
                        <?php echo $selected_data["user_email"]; ?> </span><br /><br />
                    <a href='<?php echo "singleProductView.php?id=" . ($selected_data["id"]); ?>'
                        class="col-12 btn btn-success fs-6">Buy Now</a>
                    <button class="col-12 btn btn-dark mt-2 bi bi-cart-plus-fill fs-6"
                        onclick="addToCart(<?php echo $selected_data['id']; ?>);">
                    </button>
                    <button class="col-12 btn btn-primary mt-2 bi bi-heart-fill text-danger fs-6"
                        onclick="addToWatchlist(<?php echo $selected_data['id']; ?>);">
                    </button>

                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

<div class="offset-2 offset-md-3 col-8 col-md-6 text-center mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-md justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                    echo "#";
                } else { ?>
                        onclick="advancedSearch(<?php echo ($pageno - 1); ?>);" <?php } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) { ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="advancedSearch(<?php echo ($x); ?>);"><?php echo $x; ?></a>
                    </li>
                <?php } else { ?>
                    <li class="page-item">
                        <a class="page-link" onclick="advancedSearch(<?php echo ($x); ?>);"><?php echo $x; ?></a>
                    </li>
                <?php }
            } ?>
            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                    echo "#";
                } else { ?>
                        onclick="advancedSearch(<?php echo ($pageno + 1); ?>);" <?php } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>