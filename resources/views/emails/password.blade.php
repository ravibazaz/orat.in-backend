<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="initial-scale=1.0, width=device-width">
  <title>New password</title>
  <style type="text/css">
    @media screen {
      .email-heading h1,
      h5.closing-text {
        font-family: 'Raleway', Verdana, Arial !important;
        font-weight: normal;
      }
    }
    @media screen and (max-width: 600px) {
      .container-table {
        width: 100% !important;
        max-width: 600px;
        min-width: 300px;
      }
    }
    .no-link a {
      color: #333333 !important;
      cursor: default !important;
      text-decoration: none !important;
    }
    .closing-text {
      color: #3696c2 !important;
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #ffffff;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" id="background-table" style="border-collapse: collapse; padding: 0; margin: 0 auto; background-color: #fff; font-size: 12px;">
    <tbody>
      <tr>
        <td valign="top" class="container-td" align="center" style="font-family: Verdana, Arial; font-weight: normal; border-collapse: collapse; vertical-align: top; padding: 0; margin: 0; width: 100%;">
          <table cellpadding="0" cellspacing="0" border="0" align="center" class="container-table" style="border-collapse: collapse; padding: 0; margin: 0 auto; width: 600px;">
            <tbody>
              <tr>
                <td style="font-family: Verdana, Arial; font-weight: normal; border-collapse: collapse; vertical-align: top; padding: 0; margin: 0;">
                  <table cellpadding="0" cellspacing="0" border="0" class="logo-container" style="border-collapse: collapse; padding: 0; margin: 0; width: 100%;">
                    <tbody>
                      <tr>
                        <td class="logo" style="text-align: center; font-family: Verdana, Arial; font-weight: normal; border-collapse: collapse; vertical-align: top; padding: 15px 0 10px 5px; margin: 0;">
                          <a href="{{ $site_url ?? 'https://orat.in/' }}" style="color: #3696c2; display: block; text-decoration: none;">
                            <img src="{{ media_original_url('upload/brand/logo_1.png') }}" alt="ORAT" width="160" height="41" border="0" style="width: 160px; max-width: 180px; height: auto !important; max-height: 45px; display: block; margin: 0 auto; -ms-interpolation-mode: bicubic; outline: none; text-decoration: none;">
                          </a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
              <tr>
                <td valign="top" class="top-content" style="font-family: Verdana, Arial; font-weight: normal; border-collapse: collapse; vertical-align: top; padding: 0; margin: 0; background: #FFF;">
                  <table cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse; padding: 0; margin: 0; width: 100%;">
                    <tbody>
                      <tr>
                        <td class="action-content" style="font-family: Verdana, Arial; font-weight: normal; border-collapse: collapse; vertical-align: top; padding: 10px 0 15px 0; margin: 0; line-height: 18px;">
                          <h1 style="font-family: Verdana, Arial; font-weight: bold; font-size: 25px; margin-bottom: 25px; margin-top: 5px; line-height: 28px; color: #333333;">{{ $name }} ,</h1>
                          <p style="font-family: Roboto, 'Segoe UI', Tahoma, Verdana, Arial; font-weight: 300; font-size: 17px; line-height: 20px; color: #666666;">
                            <strong style="font-family: Verdana, Arial; font-weight: normal;">Your password has been reset.</strong>
                          </p>
                          <p style="font-family: Roboto, 'Segoe UI', Tahoma, Verdana, Arial; font-weight: 300; font-size: 17px; line-height: 20px; color: #666666;">
                            <strong style="font-family: Verdana, Arial; font-weight: normal;">Your new password is:</strong> {{ $passwordn }}
                          </p>
                          <p style="font-family: Roboto, 'Segoe UI', Tahoma, Verdana, Arial; font-weight: 300; font-size: 17px; line-height: 20px; color: #666666;">
                            You can change your password at any time by logging into
                            <a href="{{ $site_url ?? 'https://orat.in/' }}" style="color: #3696c2; text-decoration: underline;">your account</a>.
                          </p>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
          <h5 class="closing-text" style="font-family: Verdana, Arial; font-weight: normal; text-align: center; font-size: 22px; line-height: 32px; margin-bottom: 75px; margin-top: 30px; color: #3696c2;">
            Thank you, ORAT!
          </h5>
        </td>
      </tr>
    </tbody>
  </table>
</body>
</html>
