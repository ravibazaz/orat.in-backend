<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmation</title>
  <style type="text/css">
    .li a[href] { color: #f25499 !important; }
  </style>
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

                {{-- Status tracker --}}
                <tr>
                  <td colspan="7" style="padding: 28px 10px 10px; text-align: center;">
                    <table border="0" width="100%" cellspacing="0" cellpadding="0" style="font-family: Arial,sans-serif;">
                      <tbody>
                        <tr>
                          <td align="center" width="25%" valign="top">
                            <div style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #f25499; margin: 0 auto; line-height: 48px; color: #f25499; font-size: 20px;">✓</div>
                            <div style="color: #f25499; font-size: 11px; font-weight: bold; margin-top: 8px; letter-spacing: 0.5px;">ORDER CONFIRMED</div>
                          </td>
                          <td align="center" width="25%" valign="top">
                            <div style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #c9c9c9; margin: 0 auto; line-height: 48px; color: #c9c9c9; font-size: 18px;">📦</div>
                            <div style="color: #c9c9c9; font-size: 11px; font-weight: bold; margin-top: 8px; letter-spacing: 0.5px;">ORDER DISPATCHED</div>
                          </td>
                          <td align="center" width="25%" valign="top">
                            <div style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #c9c9c9; margin: 0 auto; line-height: 48px; color: #c9c9c9; font-size: 18px;">🚚</div>
                            <div style="color: #c9c9c9; font-size: 11px; font-weight: bold; margin-top: 8px; letter-spacing: 0.5px;">OUT FOR DELIVERY</div>
                          </td>
                          <td align="center" width="25%" valign="top">
                            <div style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid #c9c9c9; margin: 0 auto; line-height: 48px; color: #c9c9c9; font-size: 18px;">🏠</div>
                            <div style="color: #c9c9c9; font-size: 11px; font-weight: bold; margin-top: 8px; letter-spacing: 0.5px;">DELIVERED</div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>

                {{-- Greeting --}}
                <tr>
                  <td colspan="7">
                    <table style="font-family: Arial,sans-serif; color: #4f5a68;" border="0" width="100%" cellspacing="0" cellpadding="0">
                      <tbody>
                        <tr>
                          <td style="font-size: 18px; padding-top: 40px; padding-left: 10px; padding-right: 10px;" colspan="3">
                            @if(!empty($for_admin))
                              <strong>New order received</strong>
                            @else
                              <strong>Dear {{ $name }} ,</strong>
                            @endif
                          </td>
                        </tr>
                        <tr>
                          <td colspan="3" style="font-size: 16px; padding-top: 20px; padding-left: 10px; padding-right: 10px; line-height: 24px;">
                            @if(!empty($for_admin))
                              A new order has been placed by {{ $name }} ({{ $customer_email ?? $email }}). Order details are below.
                            @else
                              Thank you for shopping at ORAT. We will get started with your order right away. You will soon receive an automated shipping confirmation email from us. The transit time may vary based on your delivery location.
                            @endif
                          </td>
                        </tr>
                        <tr>
                          <td colspan="7" style="padding: 20px 10px 0; font-size: 18px; line-height: 24px;">
                            <strong>Here are {{ !empty($for_admin) ? 'the' : 'your' }} order details:</strong>
                          </td>
                        </tr>

                        {{-- Order meta --}}
                        <tr>
                          <td colspan="7">
                            <table style="font-family: Arial,sans-serif; border-top: solid 1px #d8d8d8; border-bottom: solid 1px #d8d8d8; padding: 10px; margin-top: 20px; margin-bottom: 20px; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                              <tbody>
                                <tr>
                                  <td valign="top" width="50%">
                                    <table style="font-family: Arial,sans-serif; color: #4f5a68;" border="0" width="100%" cellspacing="0" cellpadding="0">
                                      <tbody>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px;"><strong>Order Number</strong></td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; color: #8593a6;">{{ $order_no }}</td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; padding-top: 12px;"><strong>Date &amp; Time of Order</strong></td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; color: #8593a6;">{{ $order_datetime ?? $order_date }}</td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; padding-top: 12px;"><strong>Mode of Payment</strong></td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; color: #8593a6;">{{ $payment_method ?? 'Online' }}</td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; padding-top: 12px;"><strong>Order Status</strong></td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; color: #8593a6;">{{ strtoupper($order_status ?? 'PLACED') }}</td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </td>
                                  <td valign="top" width="50%">
                                    <table style="font-family: Arial,sans-serif; color: #4f5a68;" border="0" width="100%" cellspacing="0" cellpadding="0">
                                      <tbody>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px;"><strong>Shipping Address</strong></td>
                                        </tr>
                                        <tr>
                                          <td style="font-size: 14px; line-height: 24px; color: #8593a6;">
                                            {!! nl2br(e($shipping_address ?? 'N/A')) !!}
                                            @if(!empty($shipping_phone))
                                              <br>T: {{ $shipping_phone }}
                                            @endif
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>

                        {{-- Products --}}
                        <tr>
                          <td colspan="7">
                            <table style="font-family: Arial,sans-serif; color: #4f5a68; padding-bottom: 20px; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                              <tbody>
                                @if(!empty($products))
                                  @foreach($products as $value)
                                    <tr align="center" style="font-size: 12px;">
                                      <td width="200" valign="middle">
                                        <a href="{{ ($site_url ?? 'https://orat.in/') }}" target="_blank" style="color:#000; text-decoration: none;">
                                          <img src="{{ $value['product_thumbail'] }}" width="160" alt="{{ $value['product_title'] }}" style="width: 160px; height: auto; display: block;">
                                        </a>
                                      </td>
                                      <td valign="top" align="left" width="250">
                                        <p style="margin: 0; color: #4f5a68;">
                                          <b>{{ $value['product_title'] }}</b>
                                          @if(!empty($value['size']))
                                            <br><br><strong>Size: </strong>{{ $value['size'] }}
                                          @endif
                                          <br><br><strong>Quantity: </strong>{{ $value['quantity'] ?? 1 }}
                                        </p>
                                      </td>
                                      <td valign="top" align="center">
                                        <p style="margin: 0;"><strong><span class="price">₹{{ number_format((float)($value['saleprice'] ?? 0), 2) }}</span></strong></p>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td colspan="3">
                                        <div style="border-top: 1px solid #e0e0e0; margin-top: 10px; width: 100%;">&nbsp;</div>
                                      </td>
                                    </tr>
                                  @endforeach
                                @endif

                                @if(!empty($gifts))
                                  @foreach($gifts as $value)
                                    <tr align="center" style="font-size: 12px;">
                                      <td width="200" valign="middle">
                                        <img src="{{ $value['product_thumbail'] }}" width="160" alt="{{ $value['product_title'] }}" style="width: 160px; height: auto; display: block;">
                                      </td>
                                      <td valign="top" align="left" width="250">
                                        <p style="margin: 0; color: #4f5a68;">
                                          <b>{{ $value['product_title'] }}</b>
                                          <br><br><strong>Quantity: </strong>{{ $value['quantity'] ?? 1 }}
                                          <br><br><strong>Type: </strong>Gift Card
                                        </p>
                                      </td>
                                      <td valign="top" align="center">
                                        <p style="margin: 0;"><strong><span class="price">₹{{ number_format((float)($value['saleprice'] ?? 0), 2) }}</span></strong></p>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td colspan="3">
                                        <div style="border-top: 1px solid #e0e0e0; margin-top: 10px; width: 100%;">&nbsp;</div>
                                      </td>
                                    </tr>
                                  @endforeach
                                @endif
                              </tbody>
                            </table>
                          </td>
                        </tr>

                        {{-- Totals --}}
                        <tr>
                          <td colspan="7" style="padding: 0 10px 20px;">
                            <table style="font-family: Arial,sans-serif; color: #4f5a68; width: 100%;" border="0" cellspacing="0" cellpadding="0">
                              <tbody>
                                <tr>
                                  <td width="150" align="left" style="padding: 8px 0; font-size: 14px;">Subtotal</td>
                                  <td align="right" style="padding: 8px 0; font-size: 14px;">₹{{ number_format((float)$order_sub_total, 2) }}</td>
                                </tr>
                                <tr>
                                  <td width="150" align="left" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">Shipping Amount</td>
                                  <td align="right" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">₹{{ number_format((float)($shipping_amount ?? 0), 2) }}</td>
                                </tr>
                                <tr>
                                  <td width="150" align="left" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">Discount</td>
                                  <td align="right" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">(-) ₹{{ number_format((float)$order_discount, 2) }}</td>
                                </tr>
                                @if(isset($tax_amount) && (float)$tax_amount > 0)
                                <tr>
                                  <td width="150" align="left" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">Tax</td>
                                  <td align="right" style="padding: 8px 0; font-size: 14px; border-top: 1px solid #e0e0e0;">₹{{ number_format((float)$tax_amount, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                  <td width="150" align="left" style="padding: 10px 0; border-top: 1px solid #e0e0e0;"><b style="font-size:16px;color:#e83647;">Amount Paid</b></td>
                                  <td align="right" style="padding: 10px 0; border-top: 1px solid #e0e0e0;"><b style="font-size:16px;color:#e83647;">₹{{ number_format((float)($amount_paid ?? $order_total_amount), 2) }}</b></td>
                                </tr>
                                <tr>
                                  <td width="150" align="left" style="padding: 10px 0; border-top: 1px solid #e0e0e0;"><b style="font-size:16px;color:#e83647;">Amount Due</b></td>
                                  <td align="right" style="padding: 10px 0; border-top: 1px solid #e0e0e0;"><b style="font-size:16px;color:#e83647;">₹{{ number_format((float)($amount_due ?? 0), 2) }}</b></td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>

                        {{-- Support --}}
                        <tr>
                          <td colspan="7" style="font-size: 14px; line-height: 22px; color: #8593a6; padding: 10px;">
                            In the meantime, if you have any questions regarding your order, please do not hesitate to reach out to us by email at
                            <a href="mailto:{{ config('mail.from.address') }}" style="color:#1a73e8; text-decoration: underline;">{{ config('mail.from.address') }}</a>.
                            Any of our customer service agents will be happy to help.
                            <br><br>
                            Regards,<br>
                            ORAT
                          </td>
                        </tr>

                        {{-- Notes --}}
                        <tr>
                          <td colspan="7" style="padding: 20px 10px 10px;">
                            <strong style="font-size: 14px; color: #4f5a68;">Note</strong>
                            <ul style="color: #8593a6; font-size: 13px; line-height: 22px; padding-left: 18px; margin: 10px 0 0;">
                              <li>Your order will be shipped as per the timeline shared on the website, which may or may not be inclusive of shipping time.</li>
                              <li>Once dispatched, the order typically takes 3-5 working days to reach you.</li>
                              <li>Shipping time is calculated exclusive of weekends and national holidays.</li>
                              <li>Applicable taxes in the place of delivery including VAT and import duties are as per local laws and are to be borne by the customer.</li>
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
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</body>
</html>
