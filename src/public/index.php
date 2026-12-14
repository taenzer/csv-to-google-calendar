<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitaler Veranstaltungskalender</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center items-center flex-col p-10">
    <div class="bg-slate-100 max-w-5xl w-full">

        <img src="/assets/header.png" alt="Header Bild" />
        <div class="p-10">
            <p class="mb-4"> Wir heißen dich herzlich bei unserem
                brandneuen, digitalen Veranstaltungskalender willkommen! Hiermit hast du immer alle Veranstalungen in
                und
                um Tambach-Dietharz im Auge.</p>
            <p class="mb-4">Die Digitalisierung ist bekanntermaßen ein langsamer Prozess - so auch bei uns. Aktuell
                werden alle
                Termine von 2024 digitalisiert. In Zukunft wird der Kalender dann digital gepflegt.</p>

            <p class="mb-4">Sobald alle Termine digitalisiert sind, findest du auf dieser Seite einen Link zum Abonieren
                des
                Kalenders sowie eine Anleitung, wie dieser zu benutzen ist.</p>
            <p class="font-semibold">Hab bis dahin bitte noch etwas Geduld, danke!</p>
            <p class="mt-6 text-xs">&copy; TNZ Dienstleistungen <?php echo date("Y"); ?></p>
        </div>

    </div>
    <div class="max-w-5xl w-full flex justify-end gap-2 text-xs p-2 text-gray-400">
        <a href="https://www.tambach-dietharz.de/funktionsmenue/impressum" target="_blank">Impressum</a>
        <a href="/admin">Administration</a>
        <p>Version <?= htmlspecialchars(getenv("APP_VERSION") ?: "dev") ?></p>
        <p>PHP v<?= phpversion() ?></p>
    </div>
</body>

</html>