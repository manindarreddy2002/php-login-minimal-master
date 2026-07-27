-- Migration: Course Completion, Certificates, Notifications & Announcements
-- Run after existing migrations (01–05)

-- ─── Course Completions ───────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `course_completions` (
  `completion_id`  int(11)   NOT NULL AUTO_INCREMENT,
  `student_id`     int(11)   NOT NULL,
  `course_id`      int(11)   NOT NULL,
  `completed_at`   timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`completion_id`),
  UNIQUE KEY `unique_completion` (`student_id`, `course_id`),
  FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`)    ON DELETE CASCADE,
  FOREIGN KEY (`course_id`)  REFERENCES `courses`(`course_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ─── Certificates ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `certificates` (
  `certificate_id`     int(11)      NOT NULL AUTO_INCREMENT,
  `student_id`         int(11)      NOT NULL,
  `course_id`          int(11)      NOT NULL,
  `certificate_number` varchar(64)  NOT NULL,
  `issued_at`          timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`certificate_id`),
  UNIQUE KEY `unique_certificate` (`student_id`, `course_id`),
  UNIQUE KEY `unique_cert_number` (`certificate_number`),
  FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`)    ON DELETE CASCADE,
  FOREIGN KEY (`course_id`)  REFERENCES `courses`(`course_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Add issued_at if table existed before migration (safe to run multiple times)
SET @col_exists = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME   = 'certificates'
    AND COLUMN_NAME  = 'issued_at'
);
SET @sql = IF(@col_exists = 0,
  'ALTER TABLE `certificates` ADD COLUMN `issued_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ─── Announcements ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `announcements` (
  `announcement_id`  int(11)      NOT NULL AUTO_INCREMENT,
  `title`            varchar(255) NOT NULL,
  `body`             text         NOT NULL,
  `target_type`      enum('all','course') NOT NULL DEFAULT 'all',
  `target_course_id` int(11)      DEFAULT NULL,
  `scheduled_at`     datetime     DEFAULT NULL,
  `created_by`       int(11)      NOT NULL,
  `created_at`       timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`announcement_id`),
  FOREIGN KEY (`created_by`)       REFERENCES `users`(`user_id`)    ON DELETE CASCADE,
  FOREIGN KEY (`target_course_id`) REFERENCES `courses`(`course_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- ─── Notifications ────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id`  int(11)      NOT NULL AUTO_INCREMENT,
  `student_id`       int(11)      NOT NULL,
  `type`             varchar(64)  NOT NULL DEFAULT 'general',
  `message`          text         NOT NULL,
  `is_read`          tinyint(1)   NOT NULL DEFAULT 0,
  `created_at`       timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
