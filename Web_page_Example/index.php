<?php
$items = [
  ['id' => 1, 'name' => 'ノートPC', 'price' => 128000, 'stock' => 5],
  ['id' => 2, 'name' => 'ワイヤレスマウス', 'price' => 3500, 'stock' => 20],
  ['id' => 3, 'name' => 'モニター', 'price' => 29800, 'stock' => 8],
  ['id' => 4, 'name' => 'キーボード', 'price' => 8900, 'stock' => 0],
];

function h($str) {
  return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Webページ名</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>サイト名</h1>
    <nav>
      <a href="#about">このサイトについて</a>
      <a href="#news">お知らせ</a>
      <a href="#contact">お問い合わせ</a>
    </nav>
  </header>

  <main>
    <section id="about">
      <h2>このサイトについて</h2>
      <p>ここはHTMLとCSSだけで作られたシンプルなWebページのサンプルです。</p>
    </section>

    <section id="news">
      <h2>お知らせ</h2>
      <ul>
        <li><strong>2026年12月24日：</strong> メリークリスマスイヴ</li>
        <li><strong>2026年12月25日：</strong> メリークリスマス</li>
      </ul>
    </section>
    
    <section>
      <h2>商品リスト</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>商品名</th>
            <th>価格</th>
            <th>在庫</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td><?= h($item['id']) ?></td>
              <td><?= h($item['name']) ?></td>
              <td class="num">&yen;<?= number_format($item['price']) ?></td>
              <td class="num">
                <?php if ($item['stock'] > 0): ?>
                  <?= h($item['stock']) ?>個
                <?php else: ?>
                  <span class="out-of-stock">在庫なし</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <section id="contact">
      <h2>お問い合わせ</h2>
      <p>ご連絡は以下のメールアドレスまでお願いします。</p>
      <p>メール：<a href="mailto:test@example.com">test@example.com</a></p>
    </section>
  </main>

  <footer>
    <p>2026 サイト名</p>
  </footer>

</body>
</html>