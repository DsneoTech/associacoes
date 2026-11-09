<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectText }}</title>
</head>
<body style="margin:0; padding:20px 0; background:#f5f5f5;">

    <table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="border:1px solid #cccccc; background:#ffffff;">

        <tr>
            <td align="center" bgcolor="#de422d" style="padding:40px 0 30px 0; color:#ffffff; font-family:Arial, sans-serif; font-size:26px; font-weight:bold;">
                {{ config('app.name') }}
            </td>
        </tr>

        <tr>
            <td style="padding:40px 30px;">

                <table border="0" cellpadding="0" cellspacing="0" width="100%">

                    <tr>
                        <td style="color:#153643; font-family:Arial, sans-serif; font-size:24px; text-align:center;">
                            AVISO
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 0 30px 0; color:#153643; font-family:Arial, sans-serif; font-size:16px; line-height:20px; text-align:justify;">
                            {!! nl2br(e($messageText)) !!}
                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>
</html>
