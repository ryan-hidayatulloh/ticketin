CREATE TABLE media_event (
  id_media INT AUTO_INCREMENT PRIMARY KEY,
  id_event INT(11) NOT NULL,
  mime_type VARCHAR(50) NOT NULL,
  data_media LONGBLOB NOT NULL,
  FOREIGN KEY (id_event) REFERENCES `event`(id_event) ON DELETE CASCADE
) ENGINE=InnoDB;
