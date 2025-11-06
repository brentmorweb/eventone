<link type="text/css" href="/css/eShop.css" rel="stylesheet" />
<link type="text/css" href="/css/cart.css" rel="stylesheet" />

<message rel="wrongStock">
	<p style="color: red;">
		* Sorry, the products marked in red below are sold out. We have updated your cart. If you have any questions, please <a href="/contact-us">contact us</a>.
	</p>
</message>

<table class="eShop-groupList">

	<thead>
		<tr>
			<td>Cart Item</td>
			<td class="num">Price</td>
			<td class="num">Qty</td>
			<td class="num">Total</td>
			<td class="link"></td>
		</tr>
	</thead>

	<items tag="tbody">

		<message rel="emptyCart"><tr><td colspan="10">Your cart is empty</td></tr></message>

		<tr>
			<td> <h2>{title}</h2> </td>
			<td class="num"> <format method="number" decimals="2" zero="" currency="$?">{price}</format> </td>
			<td class="num"> <input type="text" name="quantity" /> </td>
			<td class="num"> <format method="number" decimals="2" zero="" currency="$?">{total}</format> </td>
			<td class="link"> <button action="remove">Remove</button> </td>
		</tr>

	</items>

	<tfoot>
		<tr>
			<td colspan="3"> <a action="back">Continue Shopping</a> </td>
			<td class="link"> <button action="update">Update Cart</button> </td>
			<td class="link"> <button action="checkout">Checkout</button> </td>
		</tr>

	</tfoot>

</table>