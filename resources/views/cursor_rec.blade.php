<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Cursor</title>
    <style>
        /* CSS for cursor element */
        .cursor {
            position: fixed;
            width: 20px;
            height: 20px;
            background-color: red;
            border-radius: 50%;
            pointer-events: none;
            /* Ensures the cursor doesn't interfere with other elements */
            z-index: 9999;
            transition: all 0.2s ease; /* Smooth transition */
            transform: translate(-50%, -50%);
            /* Ensure it's above other elements */
        }
    </style>
</head>

<body>
    <!-- Cursor element -->
    <div class="cursor"></div>

    <!-- Your content goes here -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        // JavaScript for cursor movement

        var cursor = document.querySelector('.cursor');

        function recData() {
            var uid = 1;
            $.ajax({
                url: '/rec_data',
                data: {
                    uid
                },
                success: function(e) {
                    cursor.style.left = e.x + 'px';
                    cursor.style.top = e.y + 'px';
                }
            });
        }
        var intervalId = window.setInterval(function() {
            recData();
        }, 100);
    </script>
</body>

</html>
