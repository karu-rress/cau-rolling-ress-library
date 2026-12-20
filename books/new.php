<?php
    include '../db/connect.php';

    # SUBQUERY: Determine 'newly arrived books' based on the average upload date
    $stmt = $connect->prepare("SELECT * FROM bookinfo
        WHERE DATEDIFF(uploaded, NOW()) <= (
            SELECT AVG(DATEDIFF(uploaded, NOW()))
            FROM bookinfo
        )"
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $is_admin = ($_COOKIE['userlevel'] ?? "") === 'admin';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>새로 들어온 도서 | Rolling Ress Library</title>
    <link rel="stylesheet" href="/styles/pages/listall.css">
    <link rel="stylesheet" href="/styles/form.css">
    <link rel="stylesheet" href="/styles/attribute.css">
    <link rel="stylesheet" href="/styles/part/header.css">
    <link rel="stylesheet" href="/styles/part/nav.css">
    <link rel="stylesheet" href="/styles/part/footer.css">
    <link rel="icon" href="/resources/Rolling Ress.png">
    <script defer type="module" src="/scripts/js/base.js"></script>
</head>
<body>
    <div id="wrap">
        <header include-html="/htmls/header.html"></header>
        <nav include-html="/htmls/nav.html"></nav>
        <article>
            <h1>새로 들어온 도서</h1>
            <table cellspacing="0" cellpadding="5">
            <tr>
                    <th>제목</th>
                    <th>저자</th>
                    <th>출판사</th>
                    <th>상태</th>
                </tr>
                <?php while ($row = $result->fetch_array()): ?>
                    <tr>
                    <td>
                        <?php if ($is_admin): ?>
                            <a href='/manage/about.php?isbn=<?php echo $row['isbn'] ?>'>
                        <?php else: ?>
                            <a href='/books/about.php?isbn=<?php echo $row['isbn'] ?>'>
                        <?php endif; ?>
                        <span class='book_title'><?php echo $row['title'] ?></span>
                        </a>
                    </td>
                    <td><?php echo $row['author'] ?></td>
                    <td><?php echo $row['publisher'] ?></td>
                    <?php if (empty($row['takenby'])): ?>
                        <?php if (isset($_COOKIE['userlevel'])): ?>
                            <td class="available">이용 가능</td>
                        <?php else: ?>
                            <td>로그인 필요</td>
                        <?php endif; ?>
                    <?php else: ?>
                        <td>대출중</td>
                    <?php endif ?>
                    </tr>
            <?php endwhile ?>
            </table>
            <br><br><br>
        </article>
    </div>
    <footer include-html="/htmls/footer.html"></footer>
</body>
</html>
