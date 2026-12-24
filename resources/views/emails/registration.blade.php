<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to ORAT</title>
</head>
<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 13px; margin: 0; padding: 0; background: #ffffff;">
  <div style="font-family: Arial,sans-serif; font-size: 12px; margin: 0; padding: 0;">
    <table border="0" width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
          <td style="padding: 20px 0;" align="center" valign="top">
            <table style="border: 1px solid #e0e0e0; font-family: Arial,sans-serif; padding-left: 10px; padding-right: 10px;" border="0" width="650" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF">
              <tbody>
                {{-- Logo --}}
                <tr>
                  <td colspan="7" align="center" style="padding: 10px 0;">
                    <a href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank" style="text-decoration: none;">
                      <img src="{{ media_original_url('upload/brand/logo_1.png') }}" alt="ORAT" width="160" height="41" style="width: 160px; max-width: 180px; height: auto !important; max-height: 45px; display: block; margin: 0 auto; padding: 8px 0;">
                    </a>
                  </td>
                </tr>

                {{-- Nav --}}
                <tr>
                  <td colspan="7" style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea; padding: 0;">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="width: 100%; border-collapse: collapse;">
                      <tbody>
                        <tr bgcolor="#FFFFFF">
                          <td width="20%" align="center" valign="middle" style="width: 20%; padding: 14px 4px; font-family: Arial,sans-serif; font-size: 11px; line-height: 14px;">
                            <a style="color:#000000; text-decoration:none; display:inline-block;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=1">NEW</a>
                          </td>
                          <td width="20%" align="center" valign="middle" style="width: 20%; padding: 14px 4px; font-family: Arial,sans-serif; font-size: 11px; line-height: 14px;">
                            <a style="color:#000000; text-decoration:none; display:inline-block;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=2">DESIGNS</a>
                          </td>
                          <td width="20%" align="center" valign="middle" style="width: 20%; padding: 14px 4px; font-family: Arial,sans-serif; font-size: 11px; line-height: 14px;">
                            <a style="color:#000000; text-decoration:none; display:inline-block;" href="{{ ($site_url ?? 'https://orat.in/') }}book-appointment">BOOK APPOINTMENT</a>
                          </td>
                          <td width="20%" align="center" valign="middle" style="width: 20%; padding: 14px 4px; font-family: Arial,sans-serif; font-size: 11px; line-height: 14px;">
                            <a style="color:#000000; text-decoration:none; display:inline-block;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=4">OCCASION</a>
                          </td>
                          <td width="20%" align="center" valign="middle" style="width: 20%; padding: 14px 4px; font-family: Arial,sans-serif; font-size: 11px; line-height: 14px;">
                            <a style="color:#000000; text-decoration:none; display:inline-block;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=8">FESTIVE</a>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>

                {{-- Heading --}}
                <tr>
                  <td colspan="7" style="font-size: 22px; padding-top: 30px; padding-left: 10px; padding-right: 10px; color: #4f5a68; text-align: left;">
                    <strong>{{ !empty($for_admin) ? 'NEW USER REGISTERED' : 'WELCOME ONBOARD!' }}</strong>
                  </td>
                </tr>

                <tr>
                  <td colspan="7">
                    <table style="font-family: Arial,sans-serif; color: #4f5a68;" border="0" width="100%" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr>
                          <td style="font-size: 18px; padding-top: 17px; padding-left: 10px; padding-right: 10px;" colspan="3">
                            <strong>{{ !empty($for_admin) ? 'New customer registered' : 'Hello ' . $name . ' ,' }}</strong>
                          </td>
                        </tr>
                        @if(!empty($for_admin))
                        <tr>
                          <td colspan="3" style="font-size: 14px; line-height: 22px; padding: 17px 10px;">
                            {{ $name }} has created an account with the email {{ $customer_email ?? $email }}.
                          </td>
                        </tr>
                        @else
                        <tr>
                          <td colspan="3" style="font-size: 14px; padding-top: 17px; padding-left: 10px; padding-right: 10px; line-height: 22px;">
                            Thank you for Signing up!
                          </td>
                        </tr>
                        <tr>
                          <td colspan="3" style="font-size: 14px; line-height: 22px; padding: 17px 10px;">
                            We are so glad that you chose to become a part of the ORAT family and we're excited to have you. As a cherished member, you will receive the earliest notifications about fresh arrivals, exciting events, celebrity insights, and exclusive deals.
                          </td>
                        </tr>
                        @endif

                        {{-- Welcome gift --}}
                        @if(!empty($welcome_code) && empty($for_admin))
                        <tr>
                          <td colspan="7" style="padding-left: 10px; padding-right: 10px;">
                            <table style="font-family: Arial,sans-serif; color: #4f5a68; border: solid 1px #ffe5ed; padding: 20px; margin-top: 10px;" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffdee1" width="100%">
                              <tbody>
                                <tr>
                                  <td style="font-size: 16px; line-height: 24px; color: #e83647; padding: 10px 16px 4px;">
                                    Congratulations!
                                  </td>
                                </tr>
                                <tr>
                                  <td style="font-size: 14px; line-height: 20px; padding: 4px 16px 16px;">
                                    As a welcome gift, get <strong>{{ $welcome_discount ?? '10%' }} discount</strong> on your next purchase with
                                    the code <strong>{{ $welcome_code }}</strong> at
                                    <a style="color:#4f5a68; text-decoration:none;" href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank">{{ $site_host ?? 'orat.in' }}</a>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                        <tr>
                          <td colspan="7" style="padding: 6px 10px 20px; text-align: right;">
                            <a style="color:#8593a6; text-decoration:none; font-size: 10px; line-height: 18px;" href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank">*T&amp;Cs Apply</a>
                          </td>
                        </tr>
                        @endif

                        @if(empty($for_admin))
                        <tr>
                          <td colspan="3" style="font-size: 14px; padding-left: 10px; padding-right: 10px; line-height: 22px;">
                            Kindly use the following email ID and password to login. You may change these anytime you wish.
                          </td>
                        </tr>
                        @endif
                      </tbody>
                    </table>
                  </td>
                </tr>

                {{-- Login credentials --}}
                <tr>
                  <td colspan="7">
                    <table style="font-family: Arial,sans-serif; border-top: solid 1px #d8d8d8; border-bottom: solid 1px #d8d8d8; padding: 10px; margin-top: 20px; margin-bottom: 20px; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                      <tbody>
                        @if(!empty($for_admin))
                        <tr>
                          <td width="100" style="font-size: 16px; line-height: 28px; color: #4f5a68; padding: 4px 0;">
                            <strong>Name</strong>
                          </td>
                          <td style="font-size: 16px; line-height: 28px; color: #8593a6; padding: 4px 0;">
                            {{ $name }}
                          </td>
                        </tr>
                        @endif
                        <tr>
                          <td width="100" style="font-size: 16px; line-height: 28px; color: #4f5a68; padding: 4px 0;">
                            <strong>Email ID</strong>
                          </td>
                          <td style="font-size: 16px; line-height: 28px; color: #8593a6; padding: 4px 0;">
                            {{ $customer_email ?? $email }}
                          </td>
                        </tr>
                        @if(empty($for_admin))
                        <tr>
                          <td width="100" style="font-size: 16px; line-height: 28px; color: #4f5a68; padding: 4px 0;">
                            <strong>Password</strong>
                          </td>
                          <td style="font-size: 16px; line-height: 28px; color: #8593a6; padding: 4px 0;">
                            ***
                          </td>
                        </tr>
                        @endif
                      </tbody>
                    </table>
                  </td>
                </tr>

                {{-- Support --}}
                <tr>
                  <td colspan="7" style="font-size: 14px; line-height: 22px; color: #8593a6; padding: 10px;">
                    In the meantime, if you have any questions, please do not hesitate to reach out to us by email at
                    <a href="mailto:{{ config('mail.from.address') }}" style="color:#1a73e8; text-decoration: underline;">{{ config('mail.from.address') }}</a>.
                    Any of our customer service agents will be happy to help.
                    <br><br>
                    <strong style="color:#4f5a68;">Regards,</strong><br>
                    <strong style="color:#4f5a68;">ORAT</strong>
                  </td>
                </tr>

                {{-- Notes --}}
                <tr>
                  <td colspan="7" style="padding: 20px 10px 10px; border-top: 1px solid #d8d8d8;">
                    <strong style="font-size: 14px; color: #4f5a68;">Note</strong>
                    <ul style="color: #8593a6; font-size: 13px; line-height: 22px; padding-left: 18px; margin: 10px 0 0;">
                      <li>Your order will be shipped as per the timeline shared on the website, which may or may not be inclusive of shipping time.</li>
                      <li>Once dispatched, the order typically takes 3-5 working days to reach you.</li>
                      <li>Shipping time is calculated exclusive of weekends and national holidays.</li>
                      <li>Custom Duties and VAT are country dependent and are to be borne by the customer.</li>
                      <li>We offer 24x7 customer care support.</li>
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td colspan="7" style="padding: 10px;">
                    <strong style="font-size: 14px; color: #4f5a68;">Terms and Conditions</strong>
                    <ul style="color: #8593a6; font-size: 13px; line-height: 22px; padding-left: 18px; margin: 10px 0 0;">
                      <li>Discount codes are applicable on the net value of the cart.</li>
                      <li>The discount cannot be clubbed with any other discount or offer.</li>
                      <li>The discount is not valid on the purchase of gift cards.</li>
                      <li>Cash on delivery may not be available if a discount is applied or on discounted products.</li>
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td colspan="7" style="padding: 20px 10px; border-top: 1px solid #e0e0e0; text-align: center;">
                    <a href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank" style="color: #ecba78; text-decoration: none; font-size: 14px;">{{ $site_host ?? 'orat.in' }}</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</body>
</html>
