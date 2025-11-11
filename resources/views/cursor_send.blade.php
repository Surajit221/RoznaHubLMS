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
        document.addEventListener('mousemove', function(e) {
            // Get cursor element
            var cursor = document.querySelector('.cursor');

            // Update cursor position based on mouse movement
            // cursor.style.left = e.pageX + 'px';
            // cursor.style.top = e.pageY + 'px';

            sendData(e.pageX,e.pageY);
        });

        function sendData(x, y) {
            var uid = 1;
            $.ajax({
                url: '/send_data',
                data: {
                    uid,
                    x,
                    y
                },
                success: function() {

                }
            });
        }
    </script>
</body>

</html>
