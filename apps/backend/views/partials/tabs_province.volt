<ul class="nav nav-tabs">
	<li{% if activeTab == 'provinces' %} class="active"{% endif %}><a href="/admin/provinces">Propinsi</a></li>
	{% if in_array(activeTab, ['cities', 'subdistricts', 'villages']) %}
		<li{% if activeTab == 'cities' %} class="active"{% endif %}><a href="/admin/cities/index/province_id:{{ province.id }}">Kabupaten / Kota</a></li>
		{% if in_array(activeTab, ['subdistricts', 'villages']) %}
			<li{% if activeTab == 'subdistricts' %} class="active"{% endif %}><a href="/admin/subdistricts/index/city_id:{{ city.id }}">Kecamatan</a></li>
			{% if activeTab == 'villages' %}
				<li class="active"><a href="#villages">Kelurahan</a></li>
			{% endif %}
		{% endif %}
	{% endif %}
</ul>