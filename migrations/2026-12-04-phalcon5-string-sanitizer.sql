-- Re-encode text stored by the Phalcon 3 "string" sanitizer in the form the
-- Phalcon 5 "string" sanitizer (htmlspecialchars, ENT_QUOTES) produces.
--
-- Phalcon 3 (FILTER_SANITIZE_STRING) encoded only quotes, as &#39; and &#34;,
-- and left & < > as typed. Phalcon 5 encodes all five characters (' as &#039;,
-- " as &quot;). Without this, a value saved before the upgrade no longer
-- matches the same input sanitized now (uniqueness checks, name lookups).
--
-- Run once, during the deploy of this version and before it serves traffic:
-- running it again would encode the ampersands a second time.
-- PostgreSQL.

BEGIN;

UPDATE cities SET
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	type = replace(replace(replace(replace(replace(replace(replace(type, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE name ~ '[&<>''"]' OR type ~ '[&<>''"]';

UPDATE messages SET
	body = replace(replace(replace(replace(replace(replace(replace(body, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	subject = replace(replace(replace(replace(replace(replace(replace(subject, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE body ~ '[&<>''"]' OR subject ~ '[&<>''"]';

UPDATE notification_templates SET
	admin_target_url = replace(replace(replace(replace(replace(replace(replace(admin_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	merchant_target_url = replace(replace(replace(replace(replace(replace(replace(merchant_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	new_mobile_target_url = replace(replace(replace(replace(replace(replace(replace(new_mobile_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	old_mobile_target_url = replace(replace(replace(replace(replace(replace(replace(old_mobile_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	title = replace(replace(replace(replace(replace(replace(replace(title, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE admin_target_url ~ '[&<>''"]' OR merchant_target_url ~ '[&<>''"]' OR name ~ '[&<>''"]' OR new_mobile_target_url ~ '[&<>''"]' OR old_mobile_target_url ~ '[&<>''"]' OR title ~ '[&<>''"]';

UPDATE notifications SET
	admin_target_url = replace(replace(replace(replace(replace(replace(replace(admin_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	merchant_target_url = replace(replace(replace(replace(replace(replace(replace(merchant_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	new_mobile_target_url = replace(replace(replace(replace(replace(replace(replace(new_mobile_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	old_mobile_target_url = replace(replace(replace(replace(replace(replace(replace(old_mobile_target_url, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	title = replace(replace(replace(replace(replace(replace(replace(title, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE admin_target_url ~ '[&<>''"]' OR merchant_target_url ~ '[&<>''"]' OR new_mobile_target_url ~ '[&<>''"]' OR old_mobile_target_url ~ '[&<>''"]' OR title ~ '[&<>''"]';

UPDATE product_categories SET
	description = replace(replace(replace(replace(replace(replace(replace(description, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	meta_desc = replace(replace(replace(replace(replace(replace(replace(meta_desc, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	meta_keyword = replace(replace(replace(replace(replace(replace(replace(meta_keyword, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	meta_title = replace(replace(replace(replace(replace(replace(replace(meta_title, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE description ~ '[&<>''"]' OR meta_desc ~ '[&<>''"]' OR meta_keyword ~ '[&<>''"]' OR meta_title ~ '[&<>''"]' OR name ~ '[&<>''"]';

UPDATE products SET
	description = replace(replace(replace(replace(replace(replace(replace(description, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	stock_unit = replace(replace(replace(replace(replace(replace(replace(stock_unit, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE description ~ '[&<>''"]' OR name ~ '[&<>''"]' OR stock_unit ~ '[&<>''"]';

UPDATE provinces SET
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE name ~ '[&<>''"]';

UPDATE settings SET
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	value = replace(replace(replace(replace(replace(replace(replace(value, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE name ~ '[&<>''"]' OR value ~ '[&<>''"]';

UPDATE subdistricts SET
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE name ~ '[&<>''"]';

UPDATE users SET
	address = replace(replace(replace(replace(replace(replace(replace(address, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	company = replace(replace(replace(replace(replace(replace(replace(company, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	email = replace(replace(replace(replace(replace(replace(replace(email, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;'),
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE address ~ '[&<>''"]' OR company ~ '[&<>''"]' OR email ~ '[&<>''"]' OR name ~ '[&<>''"]';

UPDATE villages SET
	name = replace(replace(replace(replace(replace(replace(replace(name, '&#39;', ''''), '&#34;', '"'), '&', '&amp;'), '<', '&lt;'), '>', '&gt;'), '''', '&#039;'), '"', '&quot;')
WHERE name ~ '[&<>''"]';

COMMIT;
