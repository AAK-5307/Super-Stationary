CREATE TABLE IF NOT EXISTS forumsingle
(
    post_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    topic VARCHAR(60) NOT NULL,
    comments TEXT NOT NULL,
    post_date DATETIME NOT NULL,
    PRIMARY KEY(post_id)
);