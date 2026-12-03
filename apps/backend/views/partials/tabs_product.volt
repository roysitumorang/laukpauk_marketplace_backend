<ul class="nav nav-tabs">
	<li><a href="/admin/products">Daftar Produk</a></li>
	<li{% if activeTab == 'product' %} class="active"{% endif %}><a href="/admin/products/{{ product.id }}/update">Produk</a></li>
	{% if product.id %}
		<li{% if activeTab == 'merchants' %} class="active"{% endif %}><a href="/admin/products/{{ product.id }}/merchants">Daftar Merchant</a></li>
	{% endif %}
</ul>