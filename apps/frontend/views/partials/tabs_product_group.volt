<ul class="nav nav-tabs">
	<li{% if expand == 'group' %} class="active"{% endif %}><a href="/product_groups">Group Produk</a></li>
	{% if productGroup.id %}
		<li{% if expand == 'index' %} class="active"{% endif %}><a href="/product_group_members/index/group_id:{{ productGroup.id}}">Daftar Produk</a></li>
		<li{% if expand == 'create' %} class="active"{% endif %}><a href="/product_group_members/create/product_group_id:{{ productGroup.id}}">Tambah Produk Ke Group</a></li>
	{% endif %}
</ul>