<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>You left items in your cart</title>
</head>
<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 13px; margin: 0; padding: 0; background: #ffffff;">
  <div style="font-family: Arial,sans-serif; font-size: 12px; margin: 0; padding: 0;">
    <table border="0" width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
          <td style="padding: 20px 0;" align="center" valign="top">
            <table style="border: 1px solid #e0e0e0; font-family: Arial,sans-serif;" border="0" width="650" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF">
              <tbody>
                <tr>
                  <td align="center" style="padding: 10px 0;">
                    <a href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank" style="text-decoration: none;">
                      <img src="{{ media_original_url('upload/brand/logo_1.png') }}" alt="ORAT" width="160" height="41" style="width: 160px; max-width: 180px; height: auto !important; max-height: 45px; display: block; margin: 0 auto; padding: 8px 0;">
                    </a>
                  </td>
                </tr>
                <tr>
                  <td style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea; padding: 0;">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr bgcolor="#FFFFFF">
                          <td width="20%" align="center" style="padding: 14px 4px; font-size: 11px;"><a style="color:#000; text-decoration:none;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=1">NEW</a></td>
                          <td width="20%" align="center" style="padding: 14px 4px; font-size: 11px;"><a style="color:#000; text-decoration:none;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=2">DESIGNS</a></td>
                          <td width="20%" align="center" style="padding: 14px 4px; font-size: 11px;"><a style="color:#000; text-decoration:none;" href="{{ ($site_url ?? 'https://orat.in/') }}book-appointment">BOOK APPOINTMENT</a></td>
                          <td width="20%" align="center" style="padding: 14px 4px; font-size: 11px;"><a style="color:#000; text-decoration:none;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=4">OCCASION</a></td>
                          <td width="20%" align="center" style="padding: 14px 4px; font-size: 11px;"><a style="color:#000; text-decoration:none;" href="{{ ($site_url ?? 'https://orat.in/') }}category/?campaign=8">FESTIVE</a></td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="font-size: 22px; padding: 30px 16px 0; color: #4f5a68;">
                    <strong>ITEMS WAITING IN YOUR CART</strong>
                  </td>
                </tr>
                <tr>
                  <td style="font-size: 16px; padding: 16px 16px 8px; color: #4f5a68;">
                    <strong>Hello {{ $name }} ,</strong>
                  </td>
                </tr>
                <tr>
                  <td style="font-size: 14px; line-height: 22px; padding: 0 16px 16px; color: #4f5a68;">
                    You added items to your cart but did not complete the order. They are still waiting for you.
                  </td>
                </tr>
                <tr>
                  <td style="padding: 0 16px 10px;">
                    <table width="100%" cellspacing="0" cellpadding="0" style="font-family: Arial,sans-serif; color: #4f5a68;">
                      <tbody>
                        @foreach($items as $item)
                        <tr>
                          <td width="90" valign="top" style="padding: 10px 10px 10px 0; border-top: 1px solid #e0e0e0;">
                            @if(!empty($item['image']))
                              <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" width="80" style="width: 80px; height: auto; display: block;">
                            @endif
                          </td>
                          <td valign="top" style="padding: 10px 0; border-top: 1px solid #e0e0e0; font-size: 14px; line-height: 22px;">
                            <strong>{{ $item['title'] }}</strong><br>
                            @if(!empty($item['size']))Size: {{ $item['size'] }}<br>@endif
                            Qty: {{ $item['quantity'] }}<br>
                            Price: ₹{{ number_format((float) $item['price'], 2) }}
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td align="center" style="padding: 10px 16px 28px;">
                    <a href="{{ $cart_url }}" target="_blank" style="display: inline-block; background: #ecba78; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; padding: 12px 24px; border-radius: 4px;">Return to cart</a>
                  </td>
                </tr>
                <tr>
                  <td style="font-size: 14px; line-height: 22px; color: #8593a6; padding: 10px 16px 24px; border-top: 1px solid #e0e0e0;">
                    <strong style="color:#4f5a68;">Regards,</strong><br>
                    <strong style="color:#4f5a68;">ORAT</strong>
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
