USE pecacerta;

CREATE TABLE IF NOT EXISTS encomendas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  utilizador_id INT NOT NULL,
  peca_nome VARCHAR(100) NOT NULL,
  peca_id INT NOT NULL,
  quantidade INT UNSIGNED NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  destinatario VARCHAR(80) NOT NULL,
  telefone VARCHAR(9) NOT NULL,
  rua VARCHAR(120) NOT NULL,
  numero VARCHAR(10) NOT NULL,
  andar VARCHAR(20) NOT NULL DEFAULT '',
  codigo_postal CHAR(8) NOT NULL,
  localidade VARCHAR(60) NOT NULL,
  regiao ENUM('continente','ilhas') NOT NULL,
  pagamento ENUM('mbway','multibanco','cobranca') NOT NULL,
  estado ENUM('pendente','paga','enviada','entregue','cancelada') NOT NULL DEFAULT 'pendente',
  entrega_prevista DATETIME NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
);
