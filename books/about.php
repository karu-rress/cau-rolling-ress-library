<?php
    include '../db/connect.php';

    $isbn = $_GET['isbn'];

    # LEFT JOIN: detail information is displayed only if it exists
    $stmt = $connect->prepare("SELECT info.*, price, published, link, details.isbn AS isbn_d
        FROM bookinfo AS info
        LEFT OUTER JOIN bookdetails AS details
        ON info.isbn = details.isbn
        WHERE info.isbn = ?");
    $stmt->bind_param('i', $isbn);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_array();
    $stmt->close();

    # Block access if the user tries to access with an incorrect URL
    if (isset($row['isbn']) === false) {
        http_response_code(404);
        die('404 Not found');
    }

    $checked = !empty($row['takenby']);
    $is_admin = ($_COOKIE['userlevel'] ?? "") === 'admin';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Book Info | Rolling Ress Library</title>
    <link rel="stylesheet" href="/styles/pages/about.css">
    <link rel="stylesheet" href="/styles/attribute.css">
    <link rel="stylesheet" href="/styles/part/header.css">
    <link rel="stylesheet" href="/styles/part/nav.css">
    <link rel="stylesheet" href="/styles/part/footer.css">
    <link rel="icon" href="/resources/Rolling Ress.png">
    <script defer type="module" src="/scripts/js/base.js"></script>
</head>
<body>
    <header include-html="/htmls/header.html"></header>
    <nav include-html="/htmls/nav.html"></nav>
    <article>
    <h1>책 정보</h1>
    <h2><?php echo $row['title'] ?></h2>
    <h3><?php echo $row['author'] ?> 저</h3>
    <b><?php echo $row['publisher'] ?> | ISBN <?php echo $row['isbn'] ?> | <?php echo $row['uploaded'] ?> 등록</b>
    <br><br>
    <?php if (isset($row['isbn_d'])): # Information is available in the detail table ?>
        <b>정가: <?php echo $row['price'] ?>원 | 출판일:  <?php echo $row['published'] ?> | 
        <a target="_blank" href="<?php echo $row['link'] ?>">도서 구매 링크</a></b>
        <br><br>
    <?php endif; ?>
    <br><br>
    <?php if ($is_admin): ?>
        <select name="modes" id="modes" isbn="<?php echo $row['isbn'] ?>">
            <option value="userMode">사용자 모드</option>
            <option value="adminMode">관리자 모드</option>
        </select>
        <br><br>
    <?php endif; ?>
    <h3>대출</h3>

    <?php if ($checked): # Is the book checked out?  ?>
        <?php if (isset($_COOKIE['userlevel'])): # Has logged in? ?>
            <?php if ($_COOKIE['userlevel'] == $row['takenby']): # Is it the current user? ?>
                <!-- Current user has checked out the book -->
                <p>이미 대출 중인 도서입니다. '마이페이지'에서 확인 가능합니다.</p>
                <form name="bookForm" method="post" action="../db/return.php?isbn=<?php echo $isbn ?>">
                    <input type="button" value="반납하기">
                </form>
            <?php else: ?>
                <!-- Other user has checked out the book -->
                <p>현재 다른 분께서 대출 중인 도서입니다.</p>
            <?php endif; ?>
        <?php else: ?>
            <!-- Other user has checked out the book. Prompt the user to log in. -->
            <p>현재 다른 분께서 대출 중인 도서입니다.
                <br>본인이 대출 중인 책이라면 로그인 후 확인해주세요.
            </p>
        <?php endif; ?>
    <?php else: # Is the book available for checkout? ?>
        <?php if (isset($_COOKIE['userlevel'])): # Has logged in? ?>
            <!-- Checkout -->
            <p>대출 가능한 도서입니다.</p>
            <form name="bookForm" method="post" action="../db/checkout.php?isbn=<?php echo $isbn ?>">
                <input type="button" value="대출하기">
            </form>
        <?php else: ?>
            <p>대출 가능한 도서입니다.<br>대출을 하시려면 로그인 해주세요.</p>
        <?php endif; ?>
    <?php endif;   ?>

    </article>
    <footer include-html="/htmls/footer.html"></footer>
</body>
</html>
