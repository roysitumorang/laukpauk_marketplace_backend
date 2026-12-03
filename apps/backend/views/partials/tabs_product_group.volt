<ul class="nav nav-tabs">
	<li{% if expand == 'group' %} class="active"{% endif %}><a href="/admin/product_groups">Group Produk</a></li>
	{% if productGroup.id is not empty %}
		<li{% if expand == 'index' %} class="active"{% endif %}><a href="/admin/product_group_members/index/product_group_id:{{ productGroup.id}}">Daftar Produk</a></li>
		<li{% if expand == 'create' %} class="active"{% endif %}><a href="/admin/product_group_members/create/product_group_id:{{ productGroup.id}}">Tambah Produk Ke Group</a></li>
	{% endif %}
</ul>