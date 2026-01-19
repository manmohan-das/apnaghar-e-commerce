<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>kjhbvcxsertyujmn</h1>

    <a href="" onclick="return confirm('want to delete')">delete</a>

    <script>
        function handleDeleteClick(event) {
            event.preventDefault();
            const userClickedOk = confirm('Want to delete?');

            if (userClickedOk) {
                console.log('User clicked OK');
                // proceed with deletion
                return true;
            } else {
                console.log('User clicked Cancel');
                return false; // prevent the link from navigating
            }
        }
    </script>

</body>

</html>