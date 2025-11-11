<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Password Sent</title>
</head>
<body style="font-family: 'Arial', sans-serif; background-color: #f4f4f4; padding: 20px;">
    <table width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table width="600px" style="background-color: #ffffff; border-radius: 8px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-top: 5px solid #203A5F;">
                    <tr>
                        <td style="text-align: center; padding-bottom: 20px;">
                            <img src="{{url('logo.png')}}" alt="RoznaHub Logo" style="max-width: 150px; margin-bottom: 10px;">
                            {{-- <h2 style="color: #203A5F; margin: 0;">{{env('APP_NAME')}}</h2> --}}
                            <h3 style="color: #203A5F; margin-top: 5px;">Password Reset Successful</h3>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 20px;">
                            <p style="font-size: 16px; color: #333;">Hello, {{$data['name']}}</p>
                            <p style="font-size: 16px; color: #333;">Your new password has been generated successfully. Please use the password below to log in to your account and change it for security reasons.</p>
                            <p style="font-size: 18px; font-weight: bold; color: #d32f2f; background-color: #f8d7da; padding: 10px; text-align: center; border-radius: 5px;">{{$data['password']}}</p>
                            <p style="font-size: 16px; color: #333;">For security reasons, we recommend updating your password after logging in.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding-top: 20px;">
                            <a href="{{env('APP_URL')}}signin" style="text-decoration: none; background-color: #203A5F; color: white; padding: 10px 20px; border-radius: 5px; font-size: 16px;">Login Now</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px; text-align: center; font-size: 14px; color: #777;">
                            <p>If you didn’t request this password reset, please ignore this email.</p>
                            <p>&copy; {{date('Y')}} {{env('APP_NAME')}}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
