<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ORAT</title>

<style type="text/css">
    * {
        font-family: Verdana, Arial, sans-serif;
    }
    table{
        font-size: x-small;
    }
    tfoot tr td{
        font-weight: bold;
        font-size: x-small;

    }
    table tr{
      padding: 15px 0;
    }

    .gray {
        background-color: lightgray
    }
</style>

</head>
<body>
  <center>
    <h2>Invoice</h2>
  </center>
  <table width="100%">
    <tr>
        <td valign="top"><img src="{{ media_original_url('upload/brand/logo_1.png') }}" alt="" width="150"/></td>
        <td align="right">
            <h3>{{$orderdd->useraddress->first_name.' '.$orderdd->useraddress->last_name}}</h3>
            <pre>
              {{$orderdd->useraddress->address}}
             <br>{{$orderdd->useraddress->city}},{{$orderdd->useraddress->state}} 
             <br>{{$orderdd->useraddress->zip_code}}
            </pre>
        </td>
    </tr>

  </table>

  <table width="100%">
    <tr>
        <td><strong>From:</strong> 
            JMD TEXTILES
            <br> Lyka Projects Warehouse
            <br> Junglepore Jalan Complex Kolkata
            <br> Pin Code: 711302
            <br> Email: jmdtxextile@gmail.com

        </td>
        <td><strong>To:</strong> {{$userDetails->name}}</td>
    </tr>

  </table>

  <br/>

  <table width="100%">
    <thead style="background-color: lightgray;">
      <tr>
        <th>#</th>
        <th>Item</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
       @if(!empty($orderdd->orderproduct))
              @foreach ($orderdd->orderproduct as $key=> $item)
              <tr>
                <td>{{$key+1}}</td>
                <td>
                  @php if($item->product_id){ @endphp {{ $item->product->product_title }} @php } @endphp
                  @php if($item->gift_id){ @endphp {{ $item->gift->title }} @php } @endphp
                </td>
                <td>{{ $item->amount }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->amount }}</td>
              </tr>              
              @endforeach
              @endif
    </tbody>

    <tfoot>
        <tr>
            <td colspan="3"></td>
            <td align="right">Subtotal</td>
            <td align="right"><span style="font-family: DejaVu Sans; sans-serif;">₹</span>{{$orderdd->subtotal}}</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td align="right">Discount</td>
            <td align="right"><span style="font-family: DejaVu Sans; sans-serif;">₹</span>{{$orderdd->discount}}</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td align="right">Total</td>
            <td align="right" class="gray"><span style="font-family: DejaVu Sans; sans-serif;">₹</span>{{$orderdd->total_amount}}</td>
        </tr>
    </tfoot>
  </table>

</body>
</html>