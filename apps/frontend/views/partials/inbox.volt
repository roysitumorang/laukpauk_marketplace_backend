<ul class="notifications">
	<li>
		<a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
			<i class="fa fa-envelope"></i>
			{% if count(unreadMessages) %}
			<span class="badge">{{ count(unreadMessages) }}</span>
			{% endif %}
		</a>
		<div class="dropdown-menu notification-menu">
			<div class="notification-title">
				<span class="pull-right label label-default">{{ count(unreadMessages) }}</span>
				Messages
			</div>
			<div class="content">
				<ul>
				{% for message in unreadMessages %}
					<li>
						<a href="/messages/{{ message.id }}" class="clearfix">
							<span class="title">{{ message.subject }}</span>
							<span class="message truncate">{{ message.body }}</span>
						</a>
					</li>
				{% elsefor %}
					<li>
						<a href="/messages" class="clearfix">
							<span class="title">Maaf</span>
							<span class="message">Belum ada pesan baru</span>
						</a>
					</li>
				{% endfor %}
				</ul>
				<hr>
				<div class="text-right">
					<a href="/messages" class="view-more">Tampilkan Semua</a>
				</div>
			</div>
		</div>
	</li>
	<li>
		<a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
			<i class="fa fa-bell"></i>
			{% if count(unreadNotifications) %}
			<span class="badge">{{ count(unreadNotifications) }}</span>
			{% endif %}
		</a>
		<div class="dropdown-menu notification-menu">
			<div class="notification-title">
				<span class="pull-right label label-default">{{ count(unreadNotifications) }}</span>
				Notifikasi
			</div>
			<div class="content">
				<ul>
				{% for notification in unreadNotifications %}
					<li>
						<a href="javascript:void(0)" data-id="{{ notification.id }}" data-target-url="{{ notification.merchantTargetUrl }}" class="clearfix notification">
							<span class="title">{{ notification.createdAt }}</span>
							<span class="message">{{ notification.title }}</span>
						</a>
					</li>
				{% elsefor %}
					<li>
						<a href="/web_notifications" class="clearfix">
							<span class="title">Maaf</span>
							<span class="message">Belum ada notifikasi</span>
						</a>
					</li>
				{% endfor %}
				</ul>
				<hr>
				<div class="text-right">
					<a href="/web_notifications" class="view-more">Tampilkan Semua</a>
				</div>
			</div>
		</div>
	</li>
</ul>
