<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Status Update</title>
</head>
<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 13px; margin: 0; padding: 0; background: #ffffff;">
  <div style="font-family: Arial,sans-serif; font-size: 12px; margin: 0; padding: 0;">
    <table border="0" width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
          <td style="padding: 20px 0;" align="center" valign="top">
            <table style="border: 1px solid #e0e0e0; font-family: Arial,sans-serif; padding-left: 10px; padding-right: 10px;" border="0" width="650" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF">
              <tbody>
                <tr>
                  <td colspan="7" align="center" style="padding: 10px 0;">
                    <a href="{{ $site_url ?? 'https://orat.in/' }}" target="_blank" style="text-decoration: none;">
                      <img src="{{ media_original_url('upload/brand/logo_1.png') }}" alt="ORAT" width="160" height="41" style="width: 160px; max-width: 180px; height: auto !important; max-height: 45px; display: block; margin: 0 auto; padding: 8px 0;">
                    </a>
                  </td>
                </tr>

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

                <tr>
                  <td colspan="7" style="font-size: 22px; padding-top: 30px; padding-left: 10px; padding-right: 10px; color: #4f5a68; text-align: left;">
                    <strong>{{ $heading ?? 'ORDER UPDATE' }}</strong>
                  </td>
                </tr>

                <tr>
                  <td colspan="7">
                    <table style="font-family: Arial,sans-serif; color: #4f5a68;" border="0" width="100%" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr>
                          <td style="font-size: 18px; padding-top: 17px; padding-left: 10px; padding-right: 10px;">
                            <strong>Hello {{ $name }} ,</strong>
                          </td>
                        </tr>
                        <tr>
                          <td style="font-size: 14px; padding: 17px 10px; line-height: 22px;">
                            {{ $status_message }}
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>

                <tr>
                  <td colspan="7">
                    <table style="font-family: Arial,sans-serif; border-top: solid 1px #d8d8d8; border-bottom: solid 1px #d8d8d8; padding: 10px; margin: 10px 0 20px; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr>
                          <td width="140" style="font-size: 16px; line-height: 28px; color: #4f5a68; padding: 4px 10px;">
                            <strong>Order Number</strong>
                          </td>
                          <td style="font-size: 16px; line-height: 28px; color: #8593a6; padding: 4px 10px;">
                            {{ $order_no }}
                          </td>
                        </tr>
                        @php
                          $statusColors = [
                            'placed' => ['bg' => '#eceef1', 'text' => '#697a8d'],
                            'order confirmed' => ['bg' => '#d7f5fc', 'text' => '#03a7c9'],
                            'packed' => ['bg' => '#e7e7ff', 'text' => '#696cff'],
                            'dispatched' => ['bg' => '#fff2d6', 'text' => '#c47d00'],
                            'delivered' => ['bg' => '#e8fadf', 'text' => '#56b02b'],
                            'cancelled' => ['bg' => '#ffe0db', 'text' => '#ff3e1d'],
                            'canceled' => ['bg' => '#ffe0db', 'text' => '#ff3e1d'],
                            'issue reported' => ['bg' => '#fff2d6', 'text' => '#c47d00'],
                            'resolved' => ['bg' => '#e8fadf', 'text' => '#56b02b'],
                          ];
                          $statusColor = $statusColors[strtolower(trim((string) $status))] ?? ['bg' => '#eceef1', 'text' => '#697a8d'];
                        @endphp
                        <tr>
                          <td width="140" style="font-size: 16px; line-height: 28px; color: #4f5a68; padding: 4px 10px;">
                            <strong>Status</strong>
                          </td>
                          <td style="font-size: 16px; line-height: 28px; padding: 8px 10px;">
                            <span style="display: inline-block; background-color: {{ $statusColor['bg'] }}; color: {{ $statusColor['text'] }}; font-weight: bold; font-size: 14px; line-height: 20px; padding: 6px 12px; border-radius: 4px;">{{ $status }}</span>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>

                @if(!empty($products))
                @php
                  $detailsLabel = collect($products)->contains(function ($item) {
                    return ($item['type'] ?? '') === 'gift';
                  }) ? 'Gift card details' : 'Product details';
                @endphp
                <tr>
                  <td colspan="7" style="padding: 0 10px 20px;">
                    <p style="font-family: Arial,sans-serif; font-size: 16px; color: #4f5a68; margin: 0 0 10px;"><strong>{{ $detailsLabel }}</strong></p>
                    <table style="font-family: Arial,sans-serif; color: #4f5a68; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                      <tbody>
                        @foreach($products as $product)
                        <tr>
                          <td width="90" valign="top" style="padding: 10px 10px 10px 0; border-top: 1px solid #e0e0e0;">
                            @if(!empty($product['image']))
                              <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" width="80" style="width: 80px; height: auto; display: block;">
                            @endif
                          </td>
                          <td valign="top" style="padding: 10px 0; border-top: 1px solid #e0e0e0; font-size: 14px; line-height: 22px; color: #4f5a68;">
                            <strong>{{ $product['title'] }}</strong><br>
                            @if(($product['type'] ?? '') === 'gift')
                              @if(!empty($product['code']))Gift code: {{ $product['code'] }}<br>@endif
                              @if(!empty($product['sender']))From: {{ $product['sender'] }}<br>@endif
                              @if(!empty($product['recipient']))Recipient: {{ $product['recipient'] }}<br>@endif
                              @if(!empty($product['recipient_email']))Recipient email: {{ $product['recipient_email'] }}<br>@endif
                              @if(!empty($product['message']))Message: {{ $product['message'] }}<br>@endif
                            @else
                              @if(!empty($product['sku']))SKU: {{ $product['sku'] }}<br>@endif
                              @if(!empty($product['color']))Color: {{ $product['color'] }}<br>@endif
                              @if(!empty($product['size']))Size: {{ $product['size'] }}<br>@endif
                            @endif
                            Qty: {{ $product['quantity'] }}<br>
                            Price: ₹{{ number_format((float) $product['price'], 2) }}
                            @if(!empty($product['issue']))
                              <br>Issue: {{ $product['issue'] }}
                            @endif
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </td>
                </tr>
                @endif

                <tr>
                  <td colspan="7" style="font-size: 14px; line-height: 22px; color: #8593a6; padding: 10px;">
                    If you have any questions regarding your order, please email us at
                    <a href="mailto:{{ config('mail.from.address') }}" style="color:#1a73e8; text-decoration: underline;">{{ config('mail.from.address') }}</a>.
                    <br><br>
                    <strong style="color:#4f5a68;">Regards,</strong><br>
                    <strong style="color:#4f5a68;">ORAT</strong>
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
