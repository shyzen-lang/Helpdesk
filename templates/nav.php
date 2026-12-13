<p>
    Connecté : <?= e($_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname']) ?>
    · <a href="/tickets.php">Mes tickets</a>
    · <a href="/create-ticket.php">Nouveau ticket</a>
</p>
<form method="post" action="/logout.php">
    <?= csrf_field() ?>
    <button type="submit">Se déconnecter</button>
</form>
