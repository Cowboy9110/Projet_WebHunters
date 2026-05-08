USE game_corner;

INSERT INTO permissions (permission_name) VALUES
('can_manage_users'),
('can_moderate_comments'),
('can_manage_games'),
('can_manage_reviews'),
('can_manage_wiki'),
('can_manage_newsletter'),
('can_manage_captcha'),
('can_manage_settings'),
('can_view_logs'),
('can_manage_permissions'),
('can_ban_user');


INSERT INTO role_permissions (id_role, id_permission) VALUES
(1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11);


INSERT INTO role_permissions (id_role, id_permission) VALUES
(3,2),(3,4),(3,5),(3,9),(3,11);