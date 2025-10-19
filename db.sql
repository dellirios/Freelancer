-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Copiando estrutura para tabela gestao_eventos.avaliacoes
CREATE TABLE IF NOT EXISTS `avaliacoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `avaliador_id` bigint(20) unsigned NOT NULL,
  `tipo_avaliacao` enum('experiencia','periodica','promocao','desligamento','especial') NOT NULL COMMENT 'Tipo da avaliação',
  `periodo_inicio` date NOT NULL COMMENT 'Início do período avaliado',
  `periodo_fim` date NOT NULL COMMENT 'Fim do período avaliado',
  `data_avaliacao` date NOT NULL COMMENT 'Data em que a avaliação foi realizada',
  `pontualidade` decimal(2,1) DEFAULT NULL COMMENT 'Nota para pontualidade (1-5)',
  `qualidade_trabalho` decimal(2,1) DEFAULT NULL COMMENT 'Nota para qualidade do trabalho (1-5)',
  `relacionamento_equipe` decimal(2,1) DEFAULT NULL COMMENT 'Nota para relacionamento com equipe (1-5)',
  `atendimento_cliente` decimal(2,1) DEFAULT NULL COMMENT 'Nota para atendimento ao cliente (1-5)',
  `iniciativa` decimal(2,1) DEFAULT NULL COMMENT 'Nota para iniciativa e proatividade (1-5)',
  `organizacao` decimal(2,1) DEFAULT NULL COMMENT 'Nota para organização (1-5)',
  `conhecimento_tecnico` decimal(2,1) DEFAULT NULL COMMENT 'Nota para conhecimento técnico (1-5)',
  `lideranca` decimal(2,1) DEFAULT NULL COMMENT 'Nota para liderança (1-5)',
  `adaptabilidade` decimal(2,1) DEFAULT NULL COMMENT 'Nota para adaptabilidade (1-5)',
  `cumprimento_normas` decimal(2,1) DEFAULT NULL COMMENT 'Nota para cumprimento de normas (1-5)',
  `nota_geral` decimal(3,1) NOT NULL COMMENT 'Nota geral da avaliação (1-5)',
  `pontos_fortes` text DEFAULT NULL COMMENT 'Pontos fortes identificados',
  `pontos_melhoria` text DEFAULT NULL COMMENT 'Pontos que precisam de melhoria',
  `metas_proxima_avaliacao` text DEFAULT NULL COMMENT 'Metas para a próxima avaliação',
  `plano_desenvolvimento` text DEFAULT NULL COMMENT 'Plano de desenvolvimento profissional',
  `comentarios_avaliador` text DEFAULT NULL COMMENT 'Comentários do avaliador',
  `comentarios_funcionario` text DEFAULT NULL COMMENT 'Comentários do funcionário',
  `resultado` enum('excelente','bom','satisfatorio','insatisfatorio','inadequado') NOT NULL COMMENT 'Resultado final da avaliação',
  `recomenda_promocao` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se recomenda promoção',
  `recomenda_treinamento` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se recomenda treinamento adicional',
  `aumento_sugerido` decimal(5,2) DEFAULT NULL COMMENT 'Percentual de aumento sugerido',
  `funcionario_assinou` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se o funcionário assinou a avaliação',
  `data_assinatura_funcionario` datetime DEFAULT NULL COMMENT 'Data da assinatura do funcionário',
  `status` enum('rascunho','finalizada','assinada','arquivada') NOT NULL DEFAULT 'rascunho' COMMENT 'Status da avaliação',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `avaliacoes_funcionario_id_index` (`funcionario_id`),
  KEY `avaliacoes_avaliador_id_index` (`avaliador_id`),
  KEY `avaliacoes_tipo_avaliacao_index` (`tipo_avaliacao`),
  KEY `avaliacoes_data_avaliacao_index` (`data_avaliacao`),
  KEY `avaliacoes_resultado_index` (`resultado`),
  KEY `avaliacoes_status_index` (`status`),
  KEY `avaliacoes_periodo_inicio_index` (`periodo_inicio`),
  KEY `avaliacoes_periodo_fim_index` (`periodo_fim`),
  CONSTRAINT `avaliacoes_avaliador_id_foreign` FOREIGN KEY (`avaliador_id`) REFERENCES `funcionarios` (`id`),
  CONSTRAINT `avaliacoes_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.avaliacoes: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.cache: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.cache_locks: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.cargos
CREATE TABLE IF NOT EXISTS `cargos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL COMMENT 'Nome do cargo (ex: Barman, Chef de Bar, Garçom)',
  `descricao` text DEFAULT NULL COMMENT 'Descrição detalhada das responsabilidades',
  `uniforme_padrao` text DEFAULT NULL COMMENT 'Descrição do uniforme exigido',
  `quantidade_uniformes` int(11) NOT NULL DEFAULT 1 COMMENT 'Quantidade de uniformes por funcionário',
  `epis_necessarios` text DEFAULT NULL COMMENT 'Lista de EPIs obrigatórios para o cargo',
  `salario_base` decimal(10,2) DEFAULT NULL COMMENT 'Salário base sugerido para o cargo',
  `nivel_acesso` enum('basico','intermediario','avancado','gerencial') NOT NULL DEFAULT 'basico' COMMENT 'Nível de acesso ao sistema',
  `ativo` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status do cargo no sistema',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cargos_nome_index` (`nome`),
  KEY `cargos_ativo_index` (`ativo`),
  KEY `cargos_nivel_acesso_index` (`nivel_acesso`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.cargos: ~11 rows (aproximadamente)
INSERT INTO `cargos` (`id`, `nome`, `descricao`, `uniforme_padrao`, `quantidade_uniformes`, `epis_necessarios`, `salario_base`, `nivel_acesso`, `ativo`, `created_at`, `updated_at`) VALUES
	(1, 'Auxiliar de Produção', 'Responsável por auxiliar nas atividades de produção, seguindo procedimentos e normas de segurança.', 'Camisa polo, calça jeans, calçado de segurança', 2, '"Capacete de seguran\\u00e7a, \\u00d3culos de prote\\u00e7\\u00e3o, Luvas de seguran\\u00e7a, Cal\\u00e7ado de seguran\\u00e7a, Protetor auricular"', 1500.00, 'basico', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(2, 'Operador de Máquinas', 'Opera equipamentos e máquinas industriais, realizando manutenção preventiva básica.', 'Macacão de trabalho, calçado de segurança', 2, '"Capacete de seguran\\u00e7a, \\u00d3culos de prote\\u00e7\\u00e3o, Luvas de seguran\\u00e7a, Cal\\u00e7ado de seguran\\u00e7a, Protetor auricular, Cinto de seguran\\u00e7a, M\\u00e1scara respirat\\u00f3ria"', 2200.00, 'intermediario', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(3, 'Técnico de Segurança do Trabalho', 'Responsável pela implementação e fiscalização das normas de segurança e saúde ocupacional.', 'Camisa polo, calça social, calçado de segurança', 2, '"Capacete de seguran\\u00e7a, \\u00d3culos de prote\\u00e7\\u00e3o, Cal\\u00e7ado de seguran\\u00e7a, Colete refletivo"', 3500.00, 'avancado', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(4, 'Auxiliar Administrativo', 'Executa atividades administrativas de apoio aos diversos departamentos da empresa.', 'Camisa social, calça social, calçado social', 2, '""', 1800.00, 'basico', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(5, 'Analista de RH', 'Responsável pelos processos de recursos humanos, incluindo recrutamento, seleção e desenvolvimento.', 'Traje executivo', 3, '""', 4200.00, 'intermediario', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(6, 'Supervisor de Produção', 'Supervisiona as atividades de produção, garantindo qualidade, produtividade e segurança.', 'Camisa social, calça social, calçado social', 3, '"Capacete de seguran\\u00e7a, \\u00d3culos de prote\\u00e7\\u00e3o, Cal\\u00e7ado de seguran\\u00e7a, Colete refletivo"', 5500.00, 'gerencial', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(7, 'Gerente de Operações', 'Gerencia as operações da empresa, definindo estratégias e metas operacionais.', 'Terno executivo, calçado social', 3, '"Cal\\u00e7ado de seguran\\u00e7a"', 8500.00, 'gerencial', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(8, 'Soldador', 'Executa serviços de soldagem em estruturas metálicas e equipamentos industriais.', 'Macacão de trabalho, calçado de segurança', 3, '"Capacete de seguran\\u00e7a, M\\u00e1scara de solda, Luvas de couro, Avental de couro, Cal\\u00e7ado de seguran\\u00e7a, Protetor auricular, \\u00d3culos de seguran\\u00e7a"', 2800.00, 'intermediario', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(9, 'Eletricista Industrial', 'Realiza instalação, manutenção e reparo de sistemas elétricos industriais.', 'Macacão de trabalho, calçado isolante', 2, '"Capacete de seguran\\u00e7a, \\u00d3culos de prote\\u00e7\\u00e3o, Luvas isolantes, Cal\\u00e7ado de seguran\\u00e7a, Cinto de seguran\\u00e7a, Detector de tens\\u00e3o"', 3200.00, 'avancado', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(10, 'Auxiliar de Limpeza', 'Responsável pela limpeza e organização das instalações da empresa.', 'Camiseta, calça, calçado antiderrapante', 2, '"Luvas de borracha, Cal\\u00e7ado antiderrapante, Avental imperme\\u00e1vel"', 1320.00, 'basico', 1, '2025-09-13 23:21:38', '2025-09-13 23:21:38'),
	(31, 'Barman', 'teste', NULL, 1, NULL, 0.00, 'basico', 1, '2025-09-14 16:25:19', '2025-09-14 16:25:19');

-- Copiando estrutura para tabela gestao_eventos.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categorias_nome_unique` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.categorias: ~8 rows (aproximadamente)
INSERT INTO `categorias` (`id`, `nome`, `descricao`, `created_at`, `updated_at`) VALUES
	(29, 'Bebida Alcoólica', 'Bebidas destiladas e fermentadas, como cachaça, rum, vodka e vinhos.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(30, 'Bebida Não Alcoólica', 'Bebidas para mistura, como sucos, águas e refrigerantes.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(31, 'Fruta e Polpa', 'Frutas, polpas e purês utilizados como base ou saborizante.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(32, 'Xarope e Cordial', 'Xaropes e cordiais para adoçar e dar sabor.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(33, 'Erva e Especiaria', 'Ervas frescas e especiarias para sabor e aroma.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(34, 'Licores e Vinhos', 'Licores e vinhos específicos para coquetelaria.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(35, 'Outros Insumos', 'Ingredientes diversos, como açúcares, bitters e claras de ovo.', '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(39, 'Utensílios de Bar', 'Utensílios, copos, taças e equipamentos de bar.', '2025-09-14 14:03:06', '2025-09-14 14:03:06'),
	(40, 'Copos', NULL, '2025-09-15 04:01:12', '2025-09-15 04:01:12');

-- Copiando estrutura para tabela gestao_eventos.configuracoes_sistema
CREATE TABLE IF NOT EXISTS `configuracoes_sistema` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome_sistema` varchar(255) NOT NULL DEFAULT 'Sistema de Gestão',
  `versao` varchar(255) NOT NULL DEFAULT '1.0.0',
  `ambiente` varchar(255) NOT NULL DEFAULT 'desenvolvimento',
  `logo_path` varchar(255) DEFAULT NULL,
  `favicon_path` varchar(255) DEFAULT NULL,
  `cor_primaria` varchar(255) NOT NULL DEFAULT '#3B82F6',
  `cor_secundaria` varchar(255) NOT NULL DEFAULT '#64748B',
  `email_contato` varchar(255) DEFAULT NULL,
  `telefone_contato` varchar(255) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `configuracoes_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configuracoes_json`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.configuracoes_sistema: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.coqueteis
CREATE TABLE IF NOT EXISTS `coqueteis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `instrucoes_preparo` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `modo_preparo_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `coqueteis_modo_preparo_id_foreign` (`modo_preparo_id`),
  CONSTRAINT `coqueteis_modo_preparo_id_foreign` FOREIGN KEY (`modo_preparo_id`) REFERENCES `modos_preparo` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=194 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.coqueteis: ~24 rows (aproximadamente)
INSERT INTO `coqueteis` (`id`, `nome`, `descricao`, `instrucoes_preparo`, `created_at`, `updated_at`, `modo_preparo_id`) VALUES
	(167, 'Bossa Nova Sour', 'Coquetel clássico com cachaça envelhecida e frutas vermelhas', 'Preparar em coqueteleira com gelo. Bater vigorosamente e coar.', '2025-09-12 23:43:00', '2025-09-15 03:20:33', NULL),
	(168, 'Amareto Whisky Sour', 'Variação do whisky sour com amareto', 'Preparar em coqueteleira com clara de ovo. Fazer dry shake primeiro.', '2025-09-12 23:43:54', '2025-09-12 23:43:54', NULL),
	(169, 'Amaro Berry', 'Gin com amaro e frutas vermelhas', 'Preparar em coqueteleira e finalizar com ginger ale.', '2025-09-12 23:43:54', '2025-09-12 23:43:54', NULL),
	(171, 'Aperol Spritz', 'Clássico italiano refrescante', 'Montado no copo com gelo. Finalizar com água com gás.', '2025-09-12 23:43:54', '2025-09-12 23:43:54', NULL),
	(172, 'Apple Martini', 'Martini de maçã verde', 'Preparar em coqueteleira e servir em taça martini gelada.', '2025-09-12 23:43:54', '2025-09-12 23:43:54', NULL),
	(173, 'Caipirinha Clássica', 'A caipirinha tradicional brasileira', 'Macerar o limão com açúcar, adicionar cachaça e gelo.', '2025-09-12 23:43:54', '2025-09-12 23:43:54', NULL),
	(178, 'Tequila Sunrise Tropical', 'Tequila sunrise com toque tropical de manga', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(179, 'Rum Punch Caribenho', 'Ponche caribenho com rum e frutas tropicais', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(180, 'Morango Fizz', 'Drink refrescante com morango fresco e água tônica', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(181, 'Elderflower Martini', 'Martini sofisticado com cordial de elderflower', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(182, 'Spiced Pear Cocktail', 'Coquetel aromático com pêra e especiarias', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(183, 'Pisco Maracujá', 'Drink sul-americano com pisco e maracujá', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(184, 'Herbal Garden', 'Coquetel herbáceo com gin e ervas frescas', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(185, 'Champagne Royale', 'Elegante coquetel com champagne e Grand Marnier', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(186, 'Tropical Acerola', 'Drink tropical com acerola e rum', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(187, 'Vanilla Old Fashioned', 'Old fashioned com toque de baunilha', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(188, 'Kiwi Caipirinha', 'Caipirinha exótica com kiwi fresco', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(189, 'Pink Pepper Gin', 'Gin tônica sofisticado com pimenta rosa', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(190, 'Cointreau Sour', 'Sour elegante com Cointreau', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(191, 'White Wine Spritz', 'Spritz refrescante com vinho branco', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL),
	(192, 'Abacaxi Colada Premium', 'Piña colada premium com abacaxi fresco', NULL, '2025-09-13 07:24:17', '2025-09-13 07:24:17', NULL);

-- Copiando estrutura para tabela gestao_eventos.coquetel_evento
CREATE TABLE IF NOT EXISTS `coquetel_evento` (
  `evento_id` bigint(20) unsigned NOT NULL,
  `coquetel_id` bigint(20) unsigned NOT NULL,
  `quantidade_coquetel` decimal(8,2) NOT NULL,
  PRIMARY KEY (`evento_id`,`coquetel_id`),
  KEY `coquetel_evento_coquetel_id_foreign` (`coquetel_id`),
  CONSTRAINT `coquetel_evento_coquetel_id_foreign` FOREIGN KEY (`coquetel_id`) REFERENCES `coqueteis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coquetel_evento_evento_id_foreign` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.coquetel_evento: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.coquetel_item
CREATE TABLE IF NOT EXISTS `coquetel_item` (
  `coquetel_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `quantidade` decimal(8,2) NOT NULL,
  PRIMARY KEY (`coquetel_id`,`item_id`),
  KEY `coquetel_item_item_id_foreign` (`item_id`),
  CONSTRAINT `coquetel_item_coquetel_id_foreign` FOREIGN KEY (`coquetel_id`) REFERENCES `coqueteis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coquetel_item_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.coquetel_item: ~72 rows (aproximadamente)
INSERT INTO `coquetel_item` (`coquetel_id`, `item_id`, `quantidade`) VALUES
	(167, 339, 50.00),
	(167, 340, 40.00),
	(167, 341, 25.00),
	(167, 342, 20.00),
	(168, 342, 20.00),
	(168, 343, 40.00),
	(168, 344, 20.00),
	(168, 345, 30.00),
	(168, 346, 10.00),
	(168, 347, 2.00),
	(169, 345, 20.00),
	(169, 348, 45.00),
	(169, 349, 10.00),
	(169, 350, 30.00),
	(169, 351, 100.00),
	(171, 358, 40.00),
	(171, 359, 150.00),
	(171, 360, 30.00),
	(172, 341, 20.00),
	(172, 346, 5.00),
	(172, 361, 50.00),
	(172, 362, 15.00),
	(172, 363, 30.00),
	(173, 339, 60.00),
	(173, 346, 10.00),
	(173, 384, 8.00),
	(178, 391, 50.00),
	(178, 398, 120.00),
	(179, 392, 60.00),
	(179, 397, 100.00),
	(179, 399, 80.00),
	(179, 408, 10.00),
	(180, 361, 50.00),
	(180, 395, 150.00),
	(180, 400, 80.00),
	(180, 419, 10.00),
	(181, 348, 60.00),
	(181, 407, 20.00),
	(182, 393, 50.00),
	(182, 406, 15.00),
	(182, 412, 2.00),
	(183, 394, 60.00),
	(183, 402, 40.00),
	(183, 419, 12.00),
	(184, 348, 50.00),
	(184, 395, 100.00),
	(184, 409, 3.00),
	(184, 410, 2.00),
	(185, 414, 15.00),
	(185, 416, 120.00),
	(185, 419, 5.00),
	(186, 392, 50.00),
	(186, 399, 100.00),
	(186, 403, 60.00),
	(186, 408, 8.00),
	(187, 390, 60.00),
	(187, 405, 10.00),
	(187, 419, 8.00),
	(187, 420, 3.00),
	(188, 339, 60.00),
	(188, 404, 1.00),
	(188, 419, 20.00),
	(189, 348, 50.00),
	(189, 395, 150.00),
	(189, 411, 1.00),
	(190, 413, 40.00),
	(190, 419, 15.00),
	(191, 395, 80.00),
	(191, 415, 100.00),
	(192, 392, 60.00),
	(192, 401, 100.00),
	(192, 421, 5.00),
	(192, 422, 1.00);

-- Copiando estrutura para tabela gestao_eventos.drinks
CREATE TABLE IF NOT EXISTS `drinks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `preco` decimal(8,2) NOT NULL,
  `imagem_path` varchar(255) DEFAULT NULL,
  `destaque` tinyint(1) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.drinks: ~3 rows (aproximadamente)
INSERT INTO `drinks` (`id`, `nome`, `descricao`, `preco`, `imagem_path`, `destaque`, `ativo`, `ordem`, `created_at`, `updated_at`) VALUES
	(1, 'Caixa 2 drinks 700 mL', 'Caixa 2 drinks 700 mL', 90.00, 'imagens/Galeria/drinks/1758232617_68cc802948e55.jpg', 1, 1, 0, '2025-09-19 00:56:57', '2025-09-19 00:56:57'),
	(2, 'Caixa Degustação', '5 drinks 160 mL', 150.00, 'imagens/Galeria/drinks/1758232685_68cc806d041b9.jpg', 1, 1, 0, '2025-09-19 00:58:05', '2025-09-19 00:58:05'),
	(3, 'Drinks', 'Garrafa  160 mL', 39.00, 'imagens/Galeria/drinks/1758232779_68cc80cb04540.jpg', 1, 1, 0, '2025-09-19 00:59:39', '2025-09-19 00:59:39');

-- Copiando estrutura para tabela gestao_eventos.epis
CREATE TABLE IF NOT EXISTS `epis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL COMMENT 'Nome do EPI (ex: Luvas Antiderrapantes, Óculos de Proteção)',
  `descricao` text DEFAULT NULL COMMENT 'Descrição detalhada do EPI',
  `categoria` enum('luvas','oculos','mascara','protetor_auricular','avental_protecao','calcado_seguranca','outros') NOT NULL COMMENT 'Categoria do EPI',
  `certificacao` varchar(50) DEFAULT NULL COMMENT 'Certificação do EPI (CA, ISO, etc.)',
  `tamanhos_disponiveis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array com tamanhos disponíveis quando aplicável' CHECK (json_valid(`tamanhos_disponiveis`)),
  `instrucoes_uso` text DEFAULT NULL COMMENT 'Instruções de uso e cuidados',
  `validade_dias` int(11) DEFAULT NULL COMMENT 'Validade em dias após entrega',
  `preco_unitario` decimal(8,2) DEFAULT NULL COMMENT 'Preço unitário do EPI',
  `fornecedor` varchar(100) DEFAULT NULL COMMENT 'Fornecedor do EPI',
  `estoque_minimo` int(11) NOT NULL DEFAULT 0 COMMENT 'Estoque mínimo recomendado',
  `obrigatorio_por_lei` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se é obrigatório por legislação',
  `riscos_protegidos` text DEFAULT NULL COMMENT 'Riscos que o EPI protege',
  `ativo` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se o EPI está ativo no sistema',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `epis_nome_index` (`nome`),
  KEY `epis_categoria_index` (`categoria`),
  KEY `epis_obrigatorio_por_lei_index` (`obrigatorio_por_lei`),
  KEY `epis_ativo_index` (`ativo`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.epis: ~21 rows (aproximadamente)
INSERT INTO `epis` (`id`, `nome`, `descricao`, `categoria`, `certificacao`, `tamanhos_disponiveis`, `instrucoes_uso`, `validade_dias`, `preco_unitario`, `fornecedor`, `estoque_minimo`, `obrigatorio_por_lei`, `riscos_protegidos`, `ativo`, `created_at`, `updated_at`) VALUES
	(1, 'Capacete de Segurança', 'Capacete de proteção contra impactos, fabricado em polietileno de alta densidade.', 'outros', 'CA 12345', '["\\u00danico"]', 'Verificar integridade antes do uso. Substituir em caso de rachaduras.', 1825, 25.90, 'SafetyPro', 10, 1, 'Impactos na cabeça, quedas de objetos', 1, '2025-09-13 23:26:12', '2025-09-13 23:26:12'),
	(2, 'Capacete de Segurança', 'Capacete de proteção contra impactos, fabricado em polietileno de alta densidade.', 'outros', 'CA 12345', '["\\u00danico"]', 'Verificar integridade antes do uso. Substituir em caso de rachaduras.', 1825, 25.90, 'SafetyPro', 10, 1, 'Impactos na cabeça, quedas de objetos', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(3, 'Óculos de Proteção', 'Óculos de segurança com lentes em policarbonato, proteção UV.', 'oculos', 'CA 23456', '["\\u00danico"]', 'Lentes antiembaçantes e antirrisco.', 1095, 15.50, 'VisionSafe', 10, 1, 'Proteção contra partículas e radiação UV', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(4, 'Luvas de Segurança', 'Luvas de proteção em couro bovino, punho de 7cm.', 'luvas', 'CA 34567', '["P","M","G","GG"]', 'Verificar integridade antes do uso.', 1460, 12.80, 'HandProtect', 10, 1, 'Cortes, abrasões e perfurações nas mãos', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(5, 'Calçado de Segurança', 'Botina de segurança com biqueira de aço, solado antiderrapante.', 'calcado_seguranca', 'CA 45678', '["34","35","36","37","38","39","40","41","42","43","44","45","46","47","48"]', 'Verificar solado e biqueira antes do uso.', 1825, 89.90, 'FootSafe', 10, 1, 'Impactos nos pés, perfurações, escorregões', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(6, 'Protetor Auricular', 'Protetor auricular tipo concha, atenuação de 25dB.', 'protetor_auricular', 'CA 56789', '["\\u00danico"]', 'Ajustar corretamente sobre as orelhas.', 1095, 18.70, 'HearSafe', 10, 1, 'Ruído excessivo, perda auditiva', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(7, 'Cinto de Segurança', 'Cinto de segurança tipo paraquedista com 4 pontos de ancoragem.', 'outros', 'CA 67890', '["P","M","G","GG"]', 'Inspeção obrigatória a cada 6 meses.', 1825, 145.00, 'HeightSafe', 10, 1, 'Quedas de altura', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(8, 'Máscara Respiratória', 'Respirador semifacial com filtro P2, proteção contra poeiras e névoas.', 'mascara', 'CA 78901', '["P","M","G"]', 'Teste de vedação obrigatório antes do uso.', 730, 35.60, 'BreathSafe', 10, 1, 'Inalação de poeiras e névoas tóxicas', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(9, 'Colete Refletivo', 'Colete de sinalização com faixas refletivas, alta visibilidade.', 'outros', 'CA 89012', '["P","M","G","GG"]', 'Usar sempre em áreas de trânsito de veículos.', 1460, 22.30, 'VisibilitySafe', 10, 1, 'Atropelamentos, baixa visibilidade', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(10, 'Máscara de Solda', 'Máscara de solda com visor escurecimento automático, filtro DIN 9-13.', 'outros', 'CA 90123', '["\\u00danico"]', 'Verificar funcionamento do escurecimento automático.', 1825, 185.00, 'WeldSafe', 10, 1, 'Radiação de solda, respingos metálicos', 1, '2025-09-13 23:28:13', '2025-09-13 23:28:13'),
	(11, 'Luvas de Couro para Solda', 'Luvas de couro para soldagem, manga longa 35cm.', 'luvas', 'CA 01234', '["P","M","G","GG"]', 'Verificar integridade do couro antes do uso.', 1460, 28.90, 'WeldProtect', 10, 1, 'Queimaduras por solda, respingos metálicos', 1, '2025-09-13 23:28:14', '2025-09-13 23:28:14'),
	(12, 'Capacete de Segurança', 'Capacete de proteção contra impactos, fabricado em polietileno de alta densidade.', 'outros', 'CA 12345', '["\\u00danico"]', 'Verificar integridade antes do uso. Substituir em caso de rachaduras.', 1825, 25.90, 'SafetyPro', 10, 1, 'Impactos na cabeça, quedas de objetos', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(13, 'Óculos de Proteção', 'Óculos de segurança com lentes em policarbonato, proteção UV.', 'oculos', 'CA 23456', '["\\u00danico"]', 'Lentes antiembaçantes e antirrisco.', 1095, 15.50, 'VisionSafe', 10, 1, 'Proteção contra partículas e radiação UV', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(14, 'Luvas de Segurança', 'Luvas de proteção em couro bovino, punho de 7cm.', 'luvas', 'CA 34567', '["P","M","G","GG"]', 'Verificar integridade antes do uso.', 1460, 12.80, 'HandProtect', 10, 1, 'Cortes, abrasões e perfurações nas mãos', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(15, 'Calçado de Segurança', 'Botina de segurança com biqueira de aço, solado antiderrapante.', 'calcado_seguranca', 'CA 45678', '["34","35","36","37","38","39","40","41","42","43","44","45","46","47","48"]', 'Verificar solado e biqueira antes do uso.', 1825, 89.90, 'FootSafe', 10, 1, 'Impactos nos pés, perfurações, escorregões', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(16, 'Protetor Auricular', 'Protetor auricular tipo concha, atenuação de 25dB.', 'protetor_auricular', 'CA 56789', '["\\u00danico"]', 'Ajustar corretamente sobre as orelhas.', 1095, 18.70, 'HearSafe', 10, 1, 'Ruído excessivo, perda auditiva', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(17, 'Cinto de Segurança', 'Cinto de segurança tipo paraquedista com 4 pontos de ancoragem.', 'outros', 'CA 67890', '["P","M","G","GG"]', 'Inspeção obrigatória a cada 6 meses.', 1825, 145.00, 'HeightSafe', 10, 1, 'Quedas de altura', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(18, 'Máscara Respiratória', 'Respirador semifacial com filtro P2, proteção contra poeiras e névoas.', 'mascara', 'CA 78901', '["P","M","G"]', 'Teste de vedação obrigatório antes do uso.', 730, 35.60, 'BreathSafe', 10, 1, 'Inalação de poeiras e névoas tóxicas', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(19, 'Colete Refletivo', 'Colete de sinalização com faixas refletivas, alta visibilidade.', 'outros', 'CA 89012', '["P","M","G","GG"]', 'Usar sempre em áreas de trânsito de veículos.', 1460, 22.30, 'VisibilitySafe', 10, 1, 'Atropelamentos, baixa visibilidade', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(20, 'Máscara de Solda', 'Máscara de solda com visor escurecimento automático, filtro DIN 9-13.', 'outros', 'CA 90123', '["\\u00danico"]', 'Verificar funcionamento do escurecimento automático.', 1825, 185.00, 'WeldSafe', 10, 1, 'Radiação de solda, respingos metálicos', 1, '2025-09-13 23:36:20', '2025-09-13 23:36:20'),
	(21, 'Luvas de Couro para Solda', 'Luvas de couro para soldagem, manga longa 35cm.', 'luvas', 'CA 01234', '["P","M","G","GG"]', 'Verificar integridade do couro antes do uso.', 1460, 28.90, 'WeldProtect', 10, 1, 'Queimaduras por solda, respingos metálicos', 1, '2025-09-13 23:36:21', '2025-09-13 23:36:21');

-- Copiando estrutura para tabela gestao_eventos.estoques
CREATE TABLE IF NOT EXISTS `estoques` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `quantidade` decimal(8,2) NOT NULL DEFAULT 0.00,
  `estoque_minimo` decimal(8,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `estoques_item_id_unique` (`item_id`),
  CONSTRAINT `estoques_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.estoques: ~82 rows (aproximadamente)
INSERT INTO `estoques` (`id`, `item_id`, `quantidade`, `estoque_minimo`, `created_at`, `updated_at`) VALUES
	(1, 339, 980.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(2, 340, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(3, 341, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(4, 342, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(5, 343, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(6, 344, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(7, 345, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(8, 346, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(9, 347, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(10, 348, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(11, 349, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(12, 350, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(13, 351, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(14, 352, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(15, 353, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(16, 354, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(17, 355, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(18, 356, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(19, 357, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(20, 358, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(21, 359, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(22, 360, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(23, 361, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(24, 362, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(25, 363, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(26, 364, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(27, 365, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(28, 366, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(29, 367, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(30, 368, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(31, 369, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(32, 370, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(33, 371, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(34, 372, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(35, 373, 23.00, 12.00, '2025-09-13 07:35:15', '2025-09-16 18:40:09'),
	(36, 374, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(37, 375, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(38, 376, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(39, 377, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(40, 378, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(41, 379, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(42, 380, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(43, 381, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(44, 382, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(45, 383, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(46, 384, 22.00, 2.00, '2025-09-13 07:35:15', '2025-09-16 18:40:17'),
	(47, 385, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(48, 386, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(49, 387, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(50, 388, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(51, 389, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(52, 390, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(53, 391, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(54, 392, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(55, 393, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(56, 394, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(57, 395, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(58, 396, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(59, 397, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(60, 398, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(61, 399, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(62, 400, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(63, 401, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(64, 402, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(65, 403, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(66, 404, 14.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:40:39'),
	(67, 405, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(68, 406, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(69, 407, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(70, 408, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(71, 409, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(72, 410, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(73, 411, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(74, 412, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(75, 413, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(76, 414, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(77, 415, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(78, 416, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(79, 417, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(80, 418, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(81, 419, 500.00, 100.00, '2025-09-13 07:35:15', '2025-09-16 23:16:13'),
	(82, 420, 1000.00, 200.00, '2025-09-13 07:35:15', '2025-09-16 18:37:47'),
	(83, 421, 40.00, 10.00, '2025-09-15 00:53:56', '2025-09-16 23:16:13');

-- Copiando estrutura para tabela gestao_eventos.eventos
CREATE TABLE IF NOT EXISTS `eventos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `data_evento` datetime NOT NULL,
  `duracao_horas` int(11) DEFAULT NULL COMMENT 'Duração do evento em horas',
  `numero_participantes` int(11) DEFAULT NULL COMMENT 'Número estimado de participantes',
  `local` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Planejado',
  `observacoes` text DEFAULT NULL,
  `orcamento_estimado` decimal(10,2) DEFAULT NULL COMMENT 'Orçamento estimado para o evento',
  `custo_total_real` decimal(10,2) DEFAULT NULL COMMENT 'Custo total real calculado automaticamente',
  `orcamento_total` decimal(10,2) DEFAULT NULL COMMENT 'Orçamento total aprovado para o evento',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.eventos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.evento_itens
CREATE TABLE IF NOT EXISTS `evento_itens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `evento_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `quantidade` decimal(10,3) NOT NULL COMMENT 'Quantidade do item necessária para o evento',
  `custo_unitario` decimal(8,2) NOT NULL COMMENT 'Custo unitário do item no momento da criação do evento',
  `custo_total` decimal(10,2) NOT NULL COMMENT 'Custo total calculado (quantidade * custo_unitario)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `evento_item_unique` (`evento_id`,`item_id`),
  KEY `evento_itens_item_id_foreign` (`item_id`),
  KEY `evento_itens_evento_id_item_id_index` (`evento_id`,`item_id`),
  CONSTRAINT `evento_itens_evento_id_foreign` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `evento_itens_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.evento_itens: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.failed_jobs: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.funcionarios
CREATE TABLE IF NOT EXISTS `funcionarios` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cargo_id` bigint(20) unsigned NOT NULL,
  `nome_completo` varchar(200) NOT NULL COMMENT 'Nome completo do funcionário',
  `email` varchar(255) NOT NULL COMMENT 'E-mail profissional para acesso ao sistema',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Senha criptografada para acesso',
  `foto_perfil` varchar(255) DEFAULT NULL COMMENT 'Caminho da foto do perfil',
  `telefone_principal` varchar(20) NOT NULL COMMENT 'Número de telefone principal',
  `telefones_adicionais` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array com telefones adicionais' CHECK (json_valid(`telefones_adicionais`)),
  `endereco_rua` varchar(200) DEFAULT NULL,
  `endereco_numero` varchar(20) DEFAULT NULL,
  `endereco_complemento` varchar(100) DEFAULT NULL COMMENT 'Complemento do endereço',
  `endereco_bairro` varchar(100) DEFAULT NULL,
  `endereco_cidade` varchar(100) DEFAULT NULL,
  `endereco_estado` varchar(2) DEFAULT NULL,
  `endereco_cep` varchar(10) DEFAULT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `rg_orgao_emissor` varchar(20) DEFAULT NULL COMMENT 'Órgão emissor do RG',
  `banco_nome` varchar(100) DEFAULT NULL COMMENT 'Nome do banco',
  `banco_agencia` varchar(10) DEFAULT NULL COMMENT 'Agência bancária',
  `banco_conta` varchar(20) DEFAULT NULL COMMENT 'Número da conta',
  `banco_tipo_conta` enum('corrente','poupanca') DEFAULT NULL COMMENT 'Tipo da conta bancária',
  `pix_chave` varchar(255) DEFAULT NULL COMMENT 'Chave PIX para pagamentos',
  `data_admissao` date NOT NULL COMMENT 'Data de admissão na empresa',
  `data_nascimento` date NOT NULL COMMENT 'Data de nascimento',
  `status` enum('ativo','inativo','treinamento','ferias','licenca','desligado') NOT NULL DEFAULT 'ativo' COMMENT 'Status atual do funcionário',
  `vinculo_empregaticio` enum('clt','pj','autonomo','temporario','estagiario') NOT NULL COMMENT 'Tipo de vínculo empregatício',
  `forma_pagamento` enum('diaria','mensal','comissionado','misto') NOT NULL COMMENT 'Forma de pagamento do funcionário',
  `valor_base` decimal(10,2) NOT NULL COMMENT 'Valor base (diária, salário ou % comissão)',
  `adicionais_pagamento` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Adicionais como noturno, periculosidade, etc.' CHECK (json_valid(`adicionais_pagamento`)),
  `permissoes_sistema` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Permissões específicas no sistema' CHECK (json_valid(`permissoes_sistema`)),
  `pode_acessar_sistema` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se pode acessar o sistema',
  `ultimo_acesso` timestamp NULL DEFAULT NULL COMMENT 'Último acesso ao sistema',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `funcionarios_email_unique` (`email`),
  UNIQUE KEY `funcionarios_cpf_unique` (`cpf`),
  KEY `funcionarios_cargo_id_index` (`cargo_id`),
  KEY `funcionarios_status_index` (`status`),
  KEY `funcionarios_vinculo_empregaticio_index` (`vinculo_empregaticio`),
  KEY `funcionarios_forma_pagamento_index` (`forma_pagamento`),
  KEY `funcionarios_data_admissao_index` (`data_admissao`),
  KEY `funcionarios_cpf_index` (`cpf`),
  KEY `funcionarios_email_index` (`email`),
  CONSTRAINT `funcionarios_cargo_id_foreign` FOREIGN KEY (`cargo_id`) REFERENCES `cargos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.funcionarios: ~10 rows (aproximadamente)
INSERT INTO `funcionarios` (`id`, `cargo_id`, `nome_completo`, `email`, `email_verified_at`, `password`, `foto_perfil`, `telefone_principal`, `telefones_adicionais`, `endereco_rua`, `endereco_numero`, `endereco_complemento`, `endereco_bairro`, `endereco_cidade`, `endereco_estado`, `endereco_cep`, `cpf`, `rg`, `rg_orgao_emissor`, `banco_nome`, `banco_agencia`, `banco_conta`, `banco_tipo_conta`, `pix_chave`, `data_admissao`, `data_nascimento`, `status`, `vinculo_empregaticio`, `forma_pagamento`, `valor_base`, `adicionais_pagamento`, `permissoes_sistema`, `pode_acessar_sistema`, `ultimo_acesso`, `remember_token`, `created_at`, `updated_at`) VALUES
	(5, 1, 'João Silva Santos', 'joao.silva@empresa.com', NULL, '$2y$12$tTqbrD9P9bT1FIwctt7wrO0cejV/4kQQU5hOWJCqDYvAQFxRZxzNy', NULL, '(11) 99999-1234', NULL, 'Rua das Flores', '123', NULL, 'Centro', 'São Paulo', 'SP', '01234-567', '123.456.789-01', '12.345.678-9', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2020-01-15', '1985-03-15', 'ativo', 'clt', 'mensal', 5500.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-14 02:16:51'),
	(6, 2, 'Maria Oliveira Costa', 'maria.oliveira@empresa.com', NULL, '$2y$12$dsjWg46o0OquEH92sf1Uv.cr.zuN9T4Ru7WXEnGsYN3U3.3bpfVpK', NULL, '(11) 88888-5678', NULL, 'Av. Paulista', '456', NULL, 'Bela Vista', 'São Paulo', 'SP', '01310-100', '98765432109', '987654321', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2021-03-10', '1990-07-22', 'ativo', 'clt', 'mensal', 4800.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-13 23:36:04'),
	(7, 3, 'Carlos Eduardo Ferreira', 'carlos.ferreira@empresa.com', NULL, '$2y$12$goPV63uPFhMrl90oSdyH8uPi6mXtYDIcZUTNZF93/FXIu1qDbUgNq', NULL, '(11) 77777-9012', NULL, 'Rua Augusta', '789', NULL, 'Consolação', 'São Paulo', 'SP', '01305-000', '11122233344', '111222333', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2019-08-20', '1988-12-05', 'ativo', 'clt', 'mensal', 6200.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-13 23:36:04'),
	(8, 4, 'Ana Paula Rodrigues', 'ana.rodrigues@empresa.com', NULL, '$2y$12$oUa9/bPgA1cymeM40ZLY1..z8uLlM9tqZPO6zAUpXXpkNdRxrXR7G', NULL, '(11) 66666-3456', NULL, 'Rua Oscar Freire', '321', NULL, 'Jardins', 'São Paulo', 'SP', '01426-001', '55566677788', '555666777', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2022-01-05', '1992-04-18', 'desligado', 'clt', 'mensal', 5000.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-14 16:06:04'),
	(9, 5, 'Roberto Lima Souza', 'roberto.lima@empresa.com', NULL, '$2y$12$mHCEv3AEgYO3lfFHoek1rumw3eacreDCMpmiCU//WJs/GT0T0pVc6', NULL, '(11) 55555-7890', NULL, 'Rua Consolação', '654', NULL, 'Consolação', 'São Paulo', 'SP', '01302-000', '99988877766', '999888777', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2018-11-12', '1983-09-30', 'ativo', 'clt', 'mensal', 7500.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-13 23:36:04'),
	(10, 6, 'Fernanda Santos Almeida', 'fernanda.santos@empresa.com', NULL, '$2y$12$Rs6th1YCpCcq4nCRpwDW2uy1yUxZW0HsFqzaO/DCaNTnQkgSw4aeW', NULL, '(11) 44444-2468', NULL, 'Rua Haddock Lobo', '987', NULL, 'Cerqueira César', 'São Paulo', 'SP', '01414-001', '33344455566', '333444555', 'SSP-SP', NULL, NULL, NULL, NULL, NULL, '2023-02-20', '1995-06-12', 'ativo', 'clt', 'mensal', 3800.00, NULL, NULL, 1, NULL, NULL, '2025-09-13 23:36:04', '2025-09-13 23:36:04'),
	(15, 1, 'Ana Paula Rodrigues', 'ana.paula@teste.com', NULL, '$2y$12$loO4StFTHeetY.1SOvvwdO7HYDcLoQ8jQogY6wLXG4q0YmVOYJb8G', NULL, '(11) 99999-9999', '"(11) 88888-8888, (11) 77777-7777"', 'Rua das Flores', '123', 'Apto 45', 'Centro', 'São Paulo', 'SP', '01234567', '12345678901', '123456789', 'SSP/SP', NULL, NULL, NULL, NULL, NULL, '2024-01-15', '1990-05-15', 'ativo', 'clt', 'mensal', 2500.00, NULL, NULL, 1, NULL, NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(16, 1, 'Ana Paula Rodrigues', 'ana.paula@empresa.com', NULL, '$2y$12$LDvT7DdDjIPX.zomlc5NSOjW0XGKWzzCuPK9uP3qWTnmtzt3KSTZ2', NULL, '(11) 98765-4321', NULL, 'Rua das Palmeiras', '456', NULL, 'Vila Nova', 'São Paulo', 'SP', '04567-890', '987.654.321-00', '98.765.432-1', NULL, NULL, NULL, NULL, NULL, NULL, '2024-01-15', '1990-05-20', 'ativo', 'clt', 'mensal', 4500.00, NULL, NULL, 1, NULL, NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56'),
	(17, 1, 'João Silva Teste', 'joao.teste@email.com', NULL, '$2y$12$YKDz.CM7Mrkuc9GtufHE2e/hOobkddiz7.tFrWpxn81gvlEEwtxNy', NULL, '(11) 99999-9999', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-01-01', '1990-01-01', 'ativo', 'clt', 'mensal', 2500.00, NULL, NULL, 0, NULL, NULL, '2025-09-14 02:53:11', '2025-09-14 02:53:11'),
	(19, 9, 'Danilo alexandre guloni', 'admin@admin.com.br', NULL, '$2y$12$0wvve.OTbMaXElZ3k0Opp.NSK.ryI3BgGaMEOoZsCTtmDevNBZTyi', NULL, '19996910769', NULL, 'Estrada Cristovao Machado de Campos', '461', 'apto 102', NULL, 'Florianópolis', 'SC', '88052-60', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1992-12-21', '1992-12-21', 'ativo', 'temporario', 'diaria', 20000.00, NULL, NULL, 0, NULL, NULL, '2025-09-14 02:56:58', '2025-09-15 05:09:32');

-- Copiando estrutura para tabela gestao_eventos.funcionario_eventos
CREATE TABLE IF NOT EXISTS `funcionario_eventos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `evento_id` bigint(20) unsigned NOT NULL,
  `funcao_no_evento` enum('barman','garcom','chef_bar','maitre','auxiliar','coordenador','outros') NOT NULL COMMENT 'Função exercida pelo funcionário no evento',
  `horario_entrada` datetime DEFAULT NULL COMMENT 'Horário de entrada no evento',
  `horario_saida` datetime DEFAULT NULL COMMENT 'Horário de saída do evento',
  `horas_trabalhadas` decimal(5,2) DEFAULT NULL COMMENT 'Total de horas trabalhadas',
  `valor_pago` decimal(10,2) DEFAULT NULL COMMENT 'Valor pago pela participação',
  `forma_pagamento_evento` enum('dinheiro','pix','transferencia','desconto_folha') DEFAULT NULL COMMENT 'Forma de pagamento do evento',
  `status_participacao` enum('confirmado','presente','ausente','cancelado') NOT NULL DEFAULT 'confirmado' COMMENT 'Status da participação no evento',
  `observacoes` text DEFAULT NULL COMMENT 'Observações sobre a participação',
  `avaliacao_desempenho` decimal(3,1) DEFAULT NULL COMMENT 'Avaliação do desempenho (1-5)',
  `feedback` text DEFAULT NULL COMMENT 'Feedback sobre o desempenho',
  `recomendado_novamente` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se é recomendado para futuros eventos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `funcionario_evento_unique` (`funcionario_id`,`evento_id`),
  KEY `funcionario_eventos_funcionario_id_index` (`funcionario_id`),
  KEY `funcionario_eventos_evento_id_index` (`evento_id`),
  KEY `funcionario_eventos_funcao_no_evento_index` (`funcao_no_evento`),
  KEY `funcionario_eventos_status_participacao_index` (`status_participacao`),
  KEY `funcionario_eventos_horario_entrada_index` (`horario_entrada`),
  CONSTRAINT `funcionario_eventos_evento_id_foreign` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `funcionario_eventos_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.funcionario_eventos: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.funcionario_logs
CREATE TABLE IF NOT EXISTS `funcionario_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `acao` varchar(100) NOT NULL,
  `status_anterior` varchar(50) DEFAULT NULL,
  `status_novo` varchar(50) DEFAULT NULL,
  `detalhes` text DEFAULT NULL,
  `usuario_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `funcionario_logs_funcionario_id_index` (`funcionario_id`),
  KEY `funcionario_logs_acao_index` (`acao`),
  KEY `funcionario_logs_created_at_index` (`created_at`),
  KEY `funcionario_logs_usuario_id_foreign` (`usuario_id`),
  CONSTRAINT `funcionario_logs_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `funcionario_logs_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.funcionario_logs: ~9 rows (aproximadamente)
INSERT INTO `funcionario_logs` (`id`, `funcionario_id`, `acao`, `status_anterior`, `status_novo`, `detalhes`, `usuario_id`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
	(1, 5, 'mudanca_status', 'ferias', 'ativo', '{"observacoes":"Mudan\\u00e7a autom\\u00e1tica detectada pelo Observer","timestamp":"2025-09-13T23:11:54.043623Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:11:54', '2025-09-14 02:11:54'),
	(2, 5, 'retorno_ferias', 'ferias', 'ativo', '{"timestamp":"2025-09-13T23:11:54.076365Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:11:54', '2025-09-14 02:11:54'),
	(3, 5, 'mudanca_status', 'ativo', 'ferias', '{"observacoes":"Mudan\\u00e7a autom\\u00e1tica detectada pelo Observer","timestamp":"2025-09-13T23:12:10.031422Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:12:10', '2025-09-14 02:12:10'),
	(4, 5, 'inicio_ferias', 'ativo', 'ferias', '{"dados_ferias":{"data_inicio_ferias":"2025-09-13","motivo":"Mudan\\u00e7a autom\\u00e1tica de status"},"timestamp":"2025-09-13T23:12:10.046377Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:12:10', '2025-09-14 02:12:10'),
	(5, 5, 'mudanca_status', 'ferias', 'ativo', '{"observacoes":"Mudan\\u00e7a autom\\u00e1tica detectada pelo Observer","timestamp":"2025-09-13T23:16:51.433758Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:16:51', '2025-09-14 02:16:51'),
	(6, 5, 'retorno_ferias', 'ferias', 'ativo', '{"timestamp":"2025-09-13T23:16:51.470821Z","funcionario_nome":"Jo\\u00e3o Silva Santos"}', NULL, '127.0.0.1', 'Symfony', '2025-09-14 02:16:51', '2025-09-14 02:16:51'),
	(7, 8, 'mudanca_status', 'ativo', 'ferias', '{"observacoes":"Mudan\\u00e7a autom\\u00e1tica detectada pelo Observer","timestamp":"2025-09-13T23:18:03.062880Z","funcionario_nome":"Ana Paula Rodrigues"}', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-09-14 02:18:03', '2025-09-14 02:18:03'),
	(8, 8, 'inicio_ferias', 'ativo', 'ferias', '{"dados_ferias":{"data_inicio_ferias":"2025-09-13","motivo":"Mudan\\u00e7a autom\\u00e1tica de status"},"timestamp":"2025-09-13T23:18:03.072562Z","funcionario_nome":"Ana Paula Rodrigues"}', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', '2025-09-14 02:18:03', '2025-09-14 02:18:03'),
	(9, 8, 'mudanca_status', 'ferias', 'desligado', '{"observacoes":"Mudan\\u00e7a autom\\u00e1tica detectada pelo Observer","timestamp":"2025-09-14T13:06:04.747626Z","funcionario_nome":"Ana Paula Rodrigues"}', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-09-14 16:06:04', '2025-09-14 16:06:04');

-- Copiando estrutura para tabela gestao_eventos.funcionario_treinamentos
CREATE TABLE IF NOT EXISTS `funcionario_treinamentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `treinamento_id` bigint(20) unsigned NOT NULL,
  `data_realizacao` date NOT NULL COMMENT 'Data de realização do treinamento',
  `data_vencimento` date DEFAULT NULL COMMENT 'Data de vencimento do certificado',
  `status` enum('inscrito','em_andamento','concluido','cancelado','reprovado') NOT NULL DEFAULT 'inscrito' COMMENT 'Status da participação',
  `nota` decimal(4,2) DEFAULT NULL COMMENT 'Nota obtida pelo funcionário (0-10)',
  `observacoes` text DEFAULT NULL COMMENT 'Observações sobre a participação',
  `certificado_path` varchar(255) DEFAULT NULL COMMENT 'Caminho do arquivo do certificado',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `funcionario_treinamento_unique` (`funcionario_id`,`treinamento_id`),
  KEY `funcionario_treinamentos_funcionario_id_index` (`funcionario_id`),
  KEY `funcionario_treinamentos_treinamento_id_index` (`treinamento_id`),
  KEY `funcionario_treinamentos_status_index` (`status`),
  KEY `funcionario_treinamentos_data_realizacao_index` (`data_realizacao`),
  KEY `idx_funcionario_treinamento_status` (`funcionario_id`,`status`),
  CONSTRAINT `funcionario_treinamentos_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `funcionario_treinamentos_treinamento_id_foreign` FOREIGN KEY (`treinamento_id`) REFERENCES `treinamentos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.funcionario_treinamentos: ~5 rows (aproximadamente)
INSERT INTO `funcionario_treinamentos` (`id`, `funcionario_id`, `treinamento_id`, `data_realizacao`, `data_vencimento`, `status`, `nota`, `observacoes`, `certificado_path`, `created_at`, `updated_at`) VALUES
	(1, 5, 1, '2025-02-01', NULL, 'concluido', 8.50, NULL, NULL, '2025-09-14 01:43:39', '2025-09-14 01:43:39'),
	(2, 15, 1, '2025-09-13', '2026-09-13', 'concluido', 8.50, 'Treinamento concluído com sucesso', NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(3, 15, 2, '2025-09-13', '2026-09-13', 'concluido', 8.50, 'Treinamento concluído com sucesso', NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(4, 16, 1, '2025-08-29', '2026-09-13', 'concluido', 9.00, 'Treinamento concluído com excelência', NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56'),
	(5, 16, 2, '2025-08-29', '2026-09-13', 'concluido', 9.00, 'Treinamento concluído com excelência', NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56');

-- Copiando estrutura para tabela gestao_eventos.funcionario_uniformes_epis
CREATE TABLE IF NOT EXISTS `funcionario_uniformes_epis` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `tipo_item` enum('uniforme','epi') NOT NULL COMMENT 'Tipo do item entregue',
  `uniforme_id` bigint(20) unsigned DEFAULT NULL,
  `epi_id` bigint(20) unsigned DEFAULT NULL,
  `tamanho` varchar(10) DEFAULT NULL COMMENT 'Tamanho do item entregue',
  `cor` varchar(50) DEFAULT NULL COMMENT 'Cor do item entregue',
  `quantidade` int(11) NOT NULL DEFAULT 1 COMMENT 'Quantidade de itens entregues',
  `numero_serie` varchar(100) DEFAULT NULL COMMENT 'Número de série ou identificação única',
  `data_entrega` date NOT NULL COMMENT 'Data da entrega do item',
  `entregue_por` bigint(20) unsigned NOT NULL,
  `observacoes_entrega` text DEFAULT NULL COMMENT 'Observações na entrega',
  `condicao_entrega` enum('novo','usado_bom','usado_regular','danificado') NOT NULL DEFAULT 'novo' COMMENT 'Condição do item na entrega',
  `data_devolucao` date DEFAULT NULL COMMENT 'Data da devolução do item',
  `recebido_por` bigint(20) unsigned DEFAULT NULL,
  `observacoes_devolucao` text DEFAULT NULL COMMENT 'Observações na devolução',
  `condicao_devolucao` enum('bom','regular','danificado','perdido') DEFAULT NULL COMMENT 'Condição do item na devolução',
  `valor_desconto` decimal(8,2) DEFAULT NULL COMMENT 'Valor descontado por dano/perda',
  `status` enum('entregue','em_uso','devolvido','perdido','danificado') NOT NULL DEFAULT 'entregue' COMMENT 'Status atual do item',
  `data_vencimento` date DEFAULT NULL COMMENT 'Data de vencimento (para EPIs)',
  `precisa_substituicao` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se precisa de substituição',
  `motivo_substituicao` text DEFAULT NULL COMMENT 'Motivo da necessidade de substituição',
  `historico_status` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Histórico de mudanças de status' CHECK (json_valid(`historico_status`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `funcionario_uniformes_epis_funcionario_id_index` (`funcionario_id`),
  KEY `funcionario_uniformes_epis_tipo_item_index` (`tipo_item`),
  KEY `funcionario_uniformes_epis_uniforme_id_index` (`uniforme_id`),
  KEY `funcionario_uniformes_epis_epi_id_index` (`epi_id`),
  KEY `funcionario_uniformes_epis_status_index` (`status`),
  KEY `funcionario_uniformes_epis_data_entrega_index` (`data_entrega`),
  KEY `funcionario_uniformes_epis_data_devolucao_index` (`data_devolucao`),
  KEY `funcionario_uniformes_epis_data_vencimento_index` (`data_vencimento`),
  KEY `funcionario_uniformes_epis_entregue_por_index` (`entregue_por`),
  KEY `funcionario_uniformes_epis_recebido_por_index` (`recebido_por`),
  KEY `idx_funcionario_status` (`funcionario_id`,`status`),
  CONSTRAINT `funcionario_uniformes_epis_entregue_por_foreign` FOREIGN KEY (`entregue_por`) REFERENCES `funcionarios` (`id`),
  CONSTRAINT `funcionario_uniformes_epis_epi_id_foreign` FOREIGN KEY (`epi_id`) REFERENCES `epis` (`id`),
  CONSTRAINT `funcionario_uniformes_epis_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `funcionario_uniformes_epis_recebido_por_foreign` FOREIGN KEY (`recebido_por`) REFERENCES `funcionarios` (`id`),
  CONSTRAINT `funcionario_uniformes_epis_uniforme_id_foreign` FOREIGN KEY (`uniforme_id`) REFERENCES `uniformes` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.funcionario_uniformes_epis: ~13 rows (aproximadamente)
INSERT INTO `funcionario_uniformes_epis` (`id`, `funcionario_id`, `tipo_item`, `uniforme_id`, `epi_id`, `tamanho`, `cor`, `quantidade`, `numero_serie`, `data_entrega`, `entregue_por`, `observacoes_entrega`, `condicao_entrega`, `data_devolucao`, `recebido_por`, `observacoes_devolucao`, `condicao_devolucao`, `valor_desconto`, `status`, `data_vencimento`, `precisa_substituicao`, `motivo_substituicao`, `historico_status`, `created_at`, `updated_at`) VALUES
	(1, 5, 'uniforme', 1, NULL, 'M', NULL, 2, NULL, '2025-01-15', 5, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'em_uso', NULL, 0, NULL, NULL, '2025-09-14 01:43:39', '2025-09-14 01:43:39'),
	(2, 5, 'uniforme', 1, NULL, 'M', 'Azul', 1, NULL, '2025-09-13', 5, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:16:46', '2025-09-14 02:16:46'),
	(3, 5, 'uniforme', 2, NULL, 'M', 'Azul', 1, NULL, '2025-09-13', 5, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:16:46', '2025-09-14 02:16:46'),
	(4, 5, 'epi', NULL, 1, 'M', NULL, 1, NULL, '2025-09-13', 5, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:16:46', '2025-09-14 02:16:46'),
	(5, 5, 'epi', NULL, 2, 'M', NULL, 1, NULL, '2025-09-13', 5, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:16:46', '2025-09-14 02:16:46'),
	(10, 15, 'uniforme', 1, NULL, 'M', NULL, 1, NULL, '2025-09-13', 15, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(11, 15, 'uniforme', 2, NULL, 'M', NULL, 1, NULL, '2025-09-13', 15, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(12, 15, 'uniforme', NULL, 1, 'M', NULL, 1, NULL, '2025-09-13', 15, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(13, 15, 'uniforme', NULL, 2, 'M', NULL, 1, NULL, '2025-09-13', 15, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:36:36', '2025-09-14 02:36:36'),
	(14, 16, 'uniforme', 1, NULL, 'M', 'Azul', 1, NULL, '2025-09-13', 16, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56'),
	(15, 16, 'uniforme', 2, NULL, 'M', 'Azul', 1, NULL, '2025-09-13', 16, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56'),
	(16, 16, 'epi', NULL, 1, 'M', NULL, 1, NULL, '2025-09-13', 16, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56'),
	(17, 16, 'epi', NULL, 2, 'M', NULL, 1, NULL, '2025-09-13', 16, NULL, 'novo', NULL, NULL, NULL, NULL, NULL, 'entregue', NULL, 0, NULL, NULL, '2025-09-14 02:39:56', '2025-09-14 02:39:56');

-- Copiando estrutura para tabela gestao_eventos.galerias
CREATE TABLE IF NOT EXISTS `galerias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria` varchar(255) NOT NULL,
  `imagem_path` varchar(255) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.galerias: ~12 rows (aproximadamente)
INSERT INTO `galerias` (`id`, `titulo`, `descricao`, `categoria`, `imagem_path`, `ordem`, `ativo`, `created_at`, `updated_at`) VALUES
	(1, 'Amaro Berry', 'Gin, Ramazzotti Amaro, cordial artesanal de amora, limão siciliano e ginger ale', 'cardapio', '/imagens/galeria/cardapio/1758219834_68cc4e3a5ddde.jpeg', 0, 1, '2025-09-18 21:23:54', '2025-09-18 21:23:54'),
	(2, 'Amaro Spicy', 'Rum, cordial artesanal de amoras, capim limão, gengibre e limão', 'cardapio', '/imagens/galeria/cardapio/1758220029_68cc4efd0f7e9.jpeg', 0, 1, '2025-09-18 21:27:09', '2025-09-18 21:27:09'),
	(3, 'Aperol Spritz', 'Espumante brut, Aperol e água com gás', 'cardapio', '/imagens/galeria/cardapio/1758220088_68cc4f3875007.jpeg', 0, 1, '2025-09-18 21:28:08', '2025-09-18 21:28:08'),
	(4, 'Bellini', 'Espumante brut, licor de pêssego e purê de pêssego', 'cardapio', '/imagens/galeria/cardapio/1758220124_68cc4f5c7938d.jpeg', 0, 1, '2025-09-18 21:28:44', '2025-09-18 21:28:44'),
	(5, 'Amaro Berry', 'Gin, Ramazzotti Amaro, cordial artesanal de amora, limão siciliano e ginger ale', 'eventos', '/imagens/galeria/eventos/1758220169_68cc4f892005e.jpeg', 0, 1, '2025-09-18 21:29:29', '2025-09-18 21:29:29'),
	(6, 'Amaro Spicy', 'Rum, cordial artesanal de amoras, capim limão, gengibre e limão', 'eventos', '/imagens/galeria/eventos/1758220192_68cc4fa0a28a0.jpeg', 0, 1, '2025-09-18 21:29:52', '2025-09-18 21:29:52'),
	(7, 'Aperol Spritz', 'Espumante brut, Aperol e água com gás', 'eventos', '/imagens/galeria/eventos/1758220215_68cc4fb72012f.jpeg', 0, 1, '2025-09-18 21:30:15', '2025-09-18 21:30:15'),
	(8, 'Bellini', 'Espumante brut, licor de pêssego e purê de pêssego', 'eventos', '/imagens/galeria/eventos/1758220235_68cc4fcb3b5e8.jpeg', 0, 1, '2025-09-18 21:30:35', '2025-09-18 21:30:35'),
	(9, 'Amaro Berry', 'Gin, Ramazzotti Amaro, cordial artesanal de amora, limão siciliano e ginger ale', 'consultoria', '/imagens/galeria/consultoria/1758220435_68cc509300556.jpeg', 0, 1, '2025-09-18 21:33:55', '2025-09-18 21:33:55'),
	(10, 'Amaro Spicy', 'Rum, cordial artesanal de amoras, capim limão, gengibre e limão', 'consultoria', '/imagens/galeria/consultoria/1758220453_68cc50a50bb70.jpeg', 0, 1, '2025-09-18 21:34:13', '2025-09-18 21:34:13'),
	(11, 'Bellini', 'Espumante brut, licor de pêssego e purê de pêssego', 'consultoria', '/imagens/galeria/consultoria/1758220465_68cc50b16ba7d.jpeg', 0, 1, '2025-09-18 21:34:25', '2025-09-18 21:34:25'),
	(12, 'Aperol Spritz', 'Espumante brut, Aperol e água com gás', 'consultoria', '/imagens/galeria/consultoria/1758220492_68cc50cc70d1e.jpeg', 0, 1, '2025-09-18 21:34:52', '2025-09-18 21:34:52');

-- Copiando estrutura para tabela gestao_eventos.item_modo_preparo_opcoes
CREATE TABLE IF NOT EXISTS `item_modo_preparo_opcoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `modo_preparo_opcao_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_modo_preparo_opcoes_item_id_modo_preparo_opcao_id_unique` (`item_id`,`modo_preparo_opcao_id`),
  KEY `item_modo_preparo_opcoes_modo_preparo_opcao_id_foreign` (`modo_preparo_opcao_id`),
  CONSTRAINT `item_modo_preparo_opcoes_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_modo_preparo_opcoes_modo_preparo_opcao_id_foreign` FOREIGN KEY (`modo_preparo_opcao_id`) REFERENCES `modo_preparo_opcoes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.item_modo_preparo_opcoes: ~9 rows (aproximadamente)
INSERT INTO `item_modo_preparo_opcoes` (`id`, `item_id`, `modo_preparo_opcao_id`, `created_at`, `updated_at`) VALUES
	(25, 348, 5, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(26, 348, 15, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(28, 361, 5, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(29, 361, 15, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(30, 365, 13, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(38, 421, 5, NULL, NULL),
	(39, 421, 6, NULL, NULL),
	(40, 421, 7, NULL, NULL),
	(41, 421, 8, NULL, NULL);

-- Copiando estrutura para tabela gestao_eventos.itens
CREATE TABLE IF NOT EXISTS `itens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `unidade_medida` varchar(50) NOT NULL,
  `custo_por_unidade` decimal(8,2) NOT NULL,
  `categoria_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `itens_nome_unique` (`nome`),
  KEY `itens_categoria_id_foreign` (`categoria_id`),
  CONSTRAINT `itens_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=424 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.itens: ~83 rows (aproximadamente)
INSERT INTO `itens` (`id`, `nome`, `unidade_medida`, `custo_por_unidade`, `categoria_id`, `created_at`, `updated_at`) VALUES
	(339, 'Cachaça', 'ml', 0.08, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(340, 'Cordial de Frutas vermelhas', 'ml', 0.15, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(341, 'Suco de taiti', 'ml', 0.05, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(342, 'Clara de ovo', 'ml', 0.10, 35, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(343, 'Jim Beam', 'ml', 0.25, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(344, 'Amareto St Basile', 'ml', 0.30, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(345, 'Suco de siciliano', 'ml', 0.06, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(346, 'Açúcar líquido', 'ml', 0.03, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(347, 'Angostura Dash', 'ml', 0.50, 35, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(348, 'Gin', 'ml', 0.20, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(349, 'Amaro Ramazzotti', 'ml', 0.35, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(350, 'Cordial de Amora', 'ml', 0.18, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(351, 'Ginger Ale', 'ml', 0.04, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(352, 'Cachaça ou Rum Gold', 'ml', 0.12, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(353, 'Redução de Gengibre', 'ml', 0.25, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(354, 'Xarope de Capim Limão', 'ml', 0.20, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(355, 'Xarope de Taiti', 'ml', 0.15, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(356, 'Solução Citrica', 'ml', 0.08, 35, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(357, 'Água', 'ml', 0.01, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(358, 'Aperol', 'ml', 0.28, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(359, 'Salton Brut', 'ml', 0.15, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(360, 'Água Com Gás', 'ml', 0.02, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(361, 'Vodka', 'ml', 0.18, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(362, 'Monin Maça Verde', 'ml', 0.22, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(363, 'Suco de Maça', 'ml', 0.07, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(364, 'Rum Bacardi Branco', 'ml', 0.16, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(365, 'Hortelã (folhas)', 'g', 0.15, 33, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(366, 'Mirtilo Congelado', 'g', 0.25, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(367, 'pabs ginger', 'ml', 0.05, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(368, 'Suco De Pêssego', 'ml', 0.08, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(369, 'Licor De Pêssego', 'ml', 0.32, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(370, 'Espumante Brut', 'ml', 0.12, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(371, 'Vodka Ou Cachaça', 'ml', 0.15, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(372, 'Licor Bisantino', 'ml', 0.38, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(373, 'Bergamota Fruta', 'unidade', 1.50, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(374, 'Manjericao Folhas', 'g', 0.20, 33, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(375, 'Cord Framboesa', 'ml', 0.20, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(376, 'Capim Limão', 'g', 0.12, 33, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(377, 'Siciliano', 'ml', 0.06, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(378, 'Suco De Cranberry', 'ml', 0.09, 30, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(379, 'Pure De Amora', 'ml', 0.18, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(380, 'Rum Branco', 'ml', 0.14, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(381, 'Vodka Absolut', 'ml', 0.22, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(382, 'Polpa de caju', 'ml', 0.12, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(383, 'Pure de Frutas Vermelhas', 'ml', 0.16, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(384, 'Limão taiti (pedaço)', 'unidade', 0.25, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(385, 'Polpa De Pitanga', 'ml', 0.14, 31, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(386, 'Cachaça Box', 'ml', 0.10, 29, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(387, 'Espuma De Gengibre', 'ml', 0.30, 35, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(388, 'Xarope de gengibre', 'ml', 0.18, 32, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(389, 'Triple Sec', 'ml', 0.24, 34, '2025-09-12 23:43:54', '2025-09-12 23:43:54'),
	(390, 'Whisky Jack Daniels', 'ml', 0.35, 29, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(391, 'Tequila Jose Cuervo', 'ml', 0.28, 29, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(392, 'Rum Captain Morgan', 'ml', 0.22, 29, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(393, 'Conhaque Dreher', 'ml', 0.18, 29, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(394, 'Pisco Capel', 'ml', 0.26, 29, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(395, 'Água Tônica Schweppes', 'ml', 0.03, 30, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(396, 'Refrigerante Cola', 'ml', 0.02, 30, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(397, 'Suco de Abacaxi', 'ml', 0.06, 30, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(398, 'Suco de Manga', 'ml', 0.07, 30, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(399, 'Água de Coco', 'ml', 0.04, 30, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(400, 'Morango Fresco', 'g', 0.30, 31, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(401, 'Abacaxi Fresco', 'g', 0.08, 31, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(402, 'Polpa de Maracujá', 'ml', 0.10, 31, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(403, 'Polpa de Acerola', 'ml', 0.12, 31, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(404, 'Kiwi Fresco', 'unidade', 2.50, 31, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(405, 'Xarope de Baunilha', 'ml', 0.25, 32, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(406, 'Xarope de Canela', 'ml', 0.22, 32, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(407, 'Cordial de Elderflower', 'ml', 0.35, 32, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(408, 'Mel Puro', 'ml', 0.15, 32, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(409, 'Alecrim Fresco', 'g', 0.25, 33, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(410, 'Tomilho Fresco', 'g', 0.30, 33, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(411, 'Pimenta Rosa', 'g', 0.50, 33, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(412, 'Cardamomo', 'g', 0.80, 33, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(413, 'Cointreau', 'ml', 0.45, 34, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(414, 'Grand Marnier', 'ml', 0.50, 34, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(415, 'Vinho Branco Seco', 'ml', 0.12, 34, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(416, 'Champagne Moet', 'ml', 0.80, 34, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(417, 'Gelo Seco', 'g', 0.05, 35, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(418, 'Sal Marinho', 'g', 0.02, 35, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(419, 'Açúcar Cristal', 'g', 0.01, 35, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(420, 'Bitters Orange', 'ml', 0.60, 35, '2025-09-13 07:22:12', '2025-09-13 07:22:12'),
	(421, 'Espuma Capim Limão', 'ml', 0.05, 35, '2025-09-13 17:48:34', '2025-09-15 03:37:48'),
	(422, 'Copo Americano', 'unidade', 2.50, 40, '2025-09-15 04:01:59', '2025-09-15 04:01:59'),
	(423, 'TESTE', 'ml', 0.10, 29, '2025-09-17 05:58:44', '2025-09-17 05:58:44');

-- Copiando estrutura para tabela gestao_eventos.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.jobs: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.job_batches: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.lista_compras
CREATE TABLE IF NOT EXISTS `lista_compras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `evento_id` bigint(20) unsigned NOT NULL,
  `item_id` bigint(20) unsigned NOT NULL,
  `quantidade_necessaria` decimal(10,3) NOT NULL COMMENT 'Quantidade total necessária',
  `quantidade_estoque` decimal(10,3) NOT NULL DEFAULT 0.000 COMMENT 'Quantidade disponível em estoque',
  `quantidade_comprar` decimal(10,3) NOT NULL COMMENT 'Quantidade que precisa ser comprada',
  `custo_unitario` decimal(8,2) NOT NULL COMMENT 'Custo unitário do item',
  `custo_total_compra` decimal(10,2) NOT NULL COMMENT 'Custo total da compra (quantidade_comprar * custo_unitario)',
  `status` enum('pendente','comprado','cancelado') NOT NULL DEFAULT 'pendente' COMMENT 'Status da compra',
  `observacoes` text DEFAULT NULL COMMENT 'Observações sobre a compra',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lista_compras_evento_id_status_index` (`evento_id`,`status`),
  KEY `lista_compras_item_id_status_index` (`item_id`,`status`),
  CONSTRAINT `lista_compras_evento_id_foreign` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lista_compras_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.lista_compras: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.migrations: ~47 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_09_12_180152_create_categorias_table', 1),
	(5, '2025_09_12_180209_create_itens_table', 1),
	(6, '2025_09_12_180227_create_caracteristicas_table', 1),
	(7, '2025_09_12_180239_create_caracteristica_valores_table', 1),
	(8, '2025_09_12_180251_create_coqueteis_table', 1),
	(9, '2025_09_12_180303_create_item_caracteristica_table', 1),
	(10, '2025_09_12_180316_create_coquetel_item_table', 1),
	(11, '2025_09_12_203949_add_descricao_to_categorias_table', 1),
	(12, '2025_09_12_230119_fix_modo_preparo_tables', 1),
	(13, '2025_09_13_005225_add_modo_preparo_id_to_coqueteis_table', 1),
	(14, '2025_09_13_012815_create_personal_access_tokens_table', 1),
	(15, '2025_09_13_034033_create_estoques_table', 1),
	(16, '2025_09_13_034038_create_eventos_table', 1),
	(17, '2025_09_13_034043_create_coquetel_evento_table', 1),
	(18, '2025_09_13_034047_create_movimentacoes_estoque_table', 1),
	(19, '2025_09_13_200651_create_cargos_table', 2),
	(20, '2025_09_13_200657_create_funcionarios_table', 2),
	(21, '2025_09_13_200708_create_uniformes_table', 2),
	(22, '2025_09_13_200714_create_epis_table', 2),
	(23, '2025_09_13_200719_create_treinamentos_table', 2),
	(24, '2025_09_13_200723_create_funcionario_eventos_table', 2),
	(25, '2025_09_13_200729_create_ocorrencias_table', 2),
	(26, '2025_09_13_200733_create_avaliacoes_table', 2),
	(27, '2025_09_13_200737_create_funcionario_uniformes_epis_table', 3),
	(28, '2025_09_13_211230_add_ativo_to_treinamentos_table', 4),
	(29, '2025_09_13_212107_add_nome_to_treinamentos_table', 5),
	(31, '2025_01_15_000000_create_funcionario_treinamentos_table', 6),
	(32, '2025_09_13_222718_add_status_tracking_to_related_tables', 7),
	(33, '2025_09_13_224446_create_funcionario_logs_table', 8),
	(34, '2025_09_13_234818_make_rg_cpf_endereco_nullable_in_funcionarios_table', 9),
	(35, '2025_09_14_150301_add_quantidade_estoque_to_modo_preparo_opcoes_table', 10),
	(36, '2025_09_14_154452_create_notifications_table', 10),
	(37, '2025_09_14_154639_add_observacoes_to_movimentacoes_estoque_table', 10),
	(38, '2025_09_14_224521_add_motivo_fornecedor_to_movimentacoes_estoque_table', 11),
	(39, '2025_09_15_012410_add_financial_fields_to_eventos_table', 12),
	(40, '2025_09_15_012429_create_evento_itens_table', 12),
	(41, '2025_09_15_012448_create_lista_compras_table', 12),
	(42, '2025_09_15_013109_create_evento_funcionario_table', 13),
	(43, '2025_09_15_013115_create_evento_item_table', 13),
	(44, '2025_09_15_014151_create_movimentacao_estoques_table', 14),
	(45, '2025_09_15_014940_update_eventos_table_add_missing_fields', 15),
	(46, '2025_09_15_035640_add_motivo_fornecedor_to_movimentacao_estoques_table', 16),
	(47, '2025_01_27_fix_numero_participantes_field', 17),
	(48, '2025_09_18_153337_create_galerias_table', 18),
	(49, '2025_09_18_155822_create_configuracoes_sistema_table', 19),
	(50, '2025_09_18_201948_create_drinks_table', 20);

-- Copiando estrutura para tabela gestao_eventos.modos_preparo
CREATE TABLE IF NOT EXISTS `modos_preparo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.modos_preparo: ~0 rows (aproximadamente)
INSERT INTO `modos_preparo` (`id`, `nome`, `descricao`, `ativo`, `created_at`, `updated_at`) VALUES
	(7, 'CAPIM LIMAO', NULL, 1, '2025-09-15 03:36:29', '2025-09-15 03:36:29');

-- Copiando estrutura para tabela gestao_eventos.modo_preparo_opcoes
CREATE TABLE IF NOT EXISTS `modo_preparo_opcoes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `modo_preparo_id` bigint(20) unsigned NOT NULL,
  `opcao` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `quantidade_estoque` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `modo_preparo_opcoes_modo_preparo_id_foreign` (`modo_preparo_id`),
  CONSTRAINT `modo_preparo_opcoes_modo_preparo_id_foreign` FOREIGN KEY (`modo_preparo_id`) REFERENCES `modos_preparo` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.modo_preparo_opcoes: ~4 rows (aproximadamente)
INSERT INTO `modo_preparo_opcoes` (`id`, `modo_preparo_id`, `opcao`, `descricao`, `ativo`, `quantidade_estoque`, `created_at`, `updated_at`) VALUES
	(5, 7, 'XAROPE CAPIM LIMAO', '400', 1, 0.00, '2025-09-15 03:36:29', '2025-09-15 03:36:29'),
	(6, 7, 'ÁGUA', '300', 1, 0.00, '2025-09-15 03:36:29', '2025-09-15 03:36:29'),
	(7, 7, 'SUCO DE TAITI', '150', 1, 0.00, '2025-09-15 03:36:29', '2025-09-15 03:36:29'),
	(8, 7, 'EMUSTAB (gr)', '6.5', 1, 0.00, '2025-09-15 03:36:29', '2025-09-15 03:36:29');

-- Copiando estrutura para tabela gestao_eventos.movimentacao_estoques
CREATE TABLE IF NOT EXISTS `movimentacao_estoques` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `tipo` enum('entrada','saida') NOT NULL,
  `quantidade` decimal(10,3) NOT NULL,
  `data_movimentacao` datetime NOT NULL,
  `referencia_evento_id` bigint(20) unsigned DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `motivo` varchar(255) DEFAULT NULL COMMENT 'Motivo da movimentação (ex: producao, venda, perda)',
  `fornecedor` varchar(255) DEFAULT NULL COMMENT 'Fornecedor da entrada (apenas para entradas)',
  PRIMARY KEY (`id`),
  KEY `movimentacao_estoques_item_id_tipo_index` (`item_id`,`tipo`),
  KEY `movimentacao_estoques_data_movimentacao_index` (`data_movimentacao`),
  KEY `movimentacao_estoques_referencia_evento_id_index` (`referencia_evento_id`),
  CONSTRAINT `movimentacao_estoques_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `movimentacao_estoques_referencia_evento_id_foreign` FOREIGN KEY (`referencia_evento_id`) REFERENCES `eventos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=548 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.movimentacao_estoques: ~172 rows (aproximadamente)
INSERT INTO `movimentacao_estoques` (`id`, `item_id`, `tipo`, `quantidade`, `data_movimentacao`, `referencia_evento_id`, `observacoes`, `created_at`, `updated_at`, `motivo`, `fornecedor`) VALUES
	(1, 404, 'entrada', 1.000, '2025-09-15 03:59:59', NULL, NULL, '2025-09-15 06:59:59', '2025-09-15 06:59:59', NULL, NULL),
	(2, 373, 'saida', 1.000, '2025-09-15 04:00:04', NULL, NULL, '2025-09-15 07:00:04', '2025-09-15 07:00:04', 'outros', NULL),
	(375, 392, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(376, 401, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(377, 421, 'entrada', 5.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(378, 346, 'entrada', 660.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(379, 347, 'entrada', 132.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(380, 345, 'entrada', 20.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(381, 348, 'entrada', 45.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(382, 349, 'entrada', 10.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(383, 350, 'entrada', 30.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(384, 351, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(385, 358, 'entrada', 40.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(386, 359, 'entrada', 150.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(387, 360, 'entrada', 30.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(388, 341, 'entrada', 20.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(389, 346, 'entrada', 5.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(390, 361, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(391, 362, 'entrada', 15.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(392, 363, 'entrada', 30.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(393, 339, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(394, 340, 'entrada', 40.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(395, 341, 'entrada', 25.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(396, 342, 'entrada', 20.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(397, 339, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(398, 346, 'entrada', 10.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(399, 384, 'entrada', 8.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(400, 414, 'entrada', 15.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(401, 416, 'entrada', 120.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(402, 419, 'entrada', 5.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(403, 413, 'entrada', 40.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(404, 419, 'entrada', 15.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(405, 348, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(406, 407, 'entrada', 20.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(407, 348, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(408, 395, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(409, 409, 'entrada', 3.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(410, 410, 'entrada', 2.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(411, 339, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(412, 404, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(413, 419, 'entrada', 20.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(414, 361, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(415, 395, 'entrada', 150.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(416, 400, 'entrada', 80.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(417, 419, 'entrada', 10.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(418, 348, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(419, 395, 'entrada', 150.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(420, 411, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(421, 394, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(422, 402, 'entrada', 40.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(423, 419, 'entrada', 12.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(424, 392, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(425, 397, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(426, 399, 'entrada', 80.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(427, 408, 'entrada', 10.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(428, 393, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(429, 406, 'entrada', 15.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(430, 412, 'entrada', 2.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(431, 391, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(432, 398, 'entrada', 120.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(433, 392, 'entrada', 50.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(434, 399, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(435, 403, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(436, 408, 'entrada', 8.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(437, 390, 'entrada', 60.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(438, 405, 'entrada', 10.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(439, 419, 'entrada', 8.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(440, 420, 'entrada', 3.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(441, 395, 'entrada', 80.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(442, 415, 'entrada', 100.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(443, 401, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(444, 419, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(445, 346, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(446, 357, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(447, 360, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(448, 399, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(449, 395, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(450, 409, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(451, 344, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(452, 349, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(453, 347, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(454, 358, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(455, 373, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(456, 420, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(457, 339, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(458, 386, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(459, 352, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(460, 376, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(461, 412, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(462, 416, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(463, 342, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(464, 413, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(465, 393, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(466, 375, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(467, 350, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(468, 407, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(469, 340, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(470, 421, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(471, 387, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(472, 370, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(473, 417, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(474, 348, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(475, 351, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(476, 414, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(477, 365, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(478, 343, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(479, 404, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(480, 372, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(481, 369, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(482, 384, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(483, 374, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(484, 408, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(485, 366, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(486, 362, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(487, 400, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(488, 367, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(489, 411, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(490, 394, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(491, 403, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(492, 382, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(493, 402, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(494, 385, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(495, 379, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(496, 383, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(497, 353, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(498, 396, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(499, 364, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(500, 380, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(501, 392, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(502, 418, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(503, 359, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(504, 377, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(505, 356, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(506, 397, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(507, 378, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(508, 363, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(509, 398, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(510, 368, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(511, 345, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(512, 341, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(513, 391, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(514, 410, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(515, 389, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(516, 415, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(517, 361, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(518, 381, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(519, 371, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(520, 390, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(521, 405, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(522, 406, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(523, 354, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(524, 388, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(525, 355, 'entrada', 1.000, '2025-09-16 15:37:47', NULL, 'Reversão automática - Exclusão do evento ID: 3', '2025-09-16 18:37:47', '2025-09-16 18:37:47', NULL, NULL),
	(526, 373, 'entrada', 11.000, '2025-09-16 15:40:09', NULL, NULL, '2025-09-16 18:40:09', '2025-09-16 18:40:09', NULL, NULL),
	(527, 384, 'saida', 1.000, '2025-09-16 15:40:17', NULL, NULL, '2025-09-16 18:40:17', '2025-09-16 18:40:17', 'outros', NULL),
	(538, 392, 'entrada', 180.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(539, 401, 'entrada', 300.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(540, 421, 'entrada', 15.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(541, 358, 'entrada', 120.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(542, 359, 'entrada', 450.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(543, 360, 'entrada', 90.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(544, 414, 'entrada', 45.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(545, 416, 'entrada', 360.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(546, 419, 'entrada', 15.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL),
	(547, 401, 'entrada', 3.000, '2025-09-16 20:16:13', NULL, 'Reversão automática - Exclusão do evento ID: 4', '2025-09-16 23:16:13', '2025-09-16 23:16:13', NULL, NULL);

-- Copiando estrutura para tabela gestao_eventos.movimentacoes_estoque
CREATE TABLE IF NOT EXISTS `movimentacoes_estoque` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint(20) unsigned NOT NULL,
  `tipo` enum('entrada','saida') NOT NULL,
  `quantidade` decimal(8,2) NOT NULL,
  `referencia_evento_id` bigint(20) unsigned DEFAULT NULL,
  `data_movimentacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `observacoes` text DEFAULT NULL COMMENT 'Observações sobre a movimentação',
  `motivo` varchar(255) DEFAULT NULL COMMENT 'Motivo da movimentação (ex: producao, venda, perda)',
  `fornecedor` varchar(255) DEFAULT NULL COMMENT 'Fornecedor da entrada (apenas para entradas)',
  PRIMARY KEY (`id`),
  KEY `movimentacoes_estoque_item_id_foreign` (`item_id`),
  KEY `movimentacoes_estoque_referencia_evento_id_foreign` (`referencia_evento_id`),
  CONSTRAINT `movimentacoes_estoque_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`) ON DELETE CASCADE,
  CONSTRAINT `movimentacoes_estoque_referencia_evento_id_foreign` FOREIGN KEY (`referencia_evento_id`) REFERENCES `eventos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.movimentacoes_estoque: ~11 rows (aproximadamente)
INSERT INTO `movimentacoes_estoque` (`id`, `item_id`, `tipo`, `quantidade`, `referencia_evento_id`, `data_movimentacao`, `created_at`, `updated_at`, `observacoes`, `motivo`, `fornecedor`) VALUES
	(1, 421, 'entrada', 10.00, NULL, '2025-09-15 01:04:17', '2025-09-15 01:04:17', '2025-09-15 01:04:17', NULL, NULL, NULL),
	(2, 421, 'entrada', 10.00, NULL, '2025-09-15 01:04:22', '2025-09-15 01:04:22', '2025-09-15 01:04:22', NULL, NULL, NULL),
	(3, 421, 'entrada', 20.00, NULL, '2025-09-15 01:05:04', '2025-09-15 01:05:04', '2025-09-15 01:05:04', NULL, NULL, NULL),
	(4, 339, 'saida', 20.00, NULL, '2025-09-15 01:05:40', '2025-09-15 01:05:40', '2025-09-15 01:05:40', NULL, NULL, NULL),
	(5, 404, 'saida', 1.00, NULL, '2025-09-15 01:08:04', '2025-09-15 01:08:04', '2025-09-15 01:08:04', NULL, NULL, NULL),
	(6, 404, 'entrada', 2.00, NULL, '2025-09-15 01:08:15', '2025-09-15 01:08:15', '2025-09-15 01:08:15', NULL, NULL, NULL),
	(7, 404, 'entrada', 2.00, NULL, '2025-09-15 01:17:13', '2025-09-15 01:17:13', '2025-09-15 01:17:13', NULL, NULL, NULL),
	(8, 384, 'entrada', 1.00, NULL, '2025-09-15 01:27:48', '2025-09-15 01:27:48', '2025-09-15 01:27:48', NULL, NULL, NULL),
	(9, 373, 'entrada', 1.00, NULL, '2025-09-15 01:27:54', '2025-09-15 01:27:54', '2025-09-15 01:27:54', NULL, NULL, NULL),
	(10, 384, 'entrada', 1.00, NULL, '2025-09-15 01:28:02', '2025-09-15 01:28:02', '2025-09-15 01:28:02', NULL, NULL, NULL),
	(11, 384, 'entrada', 11.00, NULL, '2025-09-15 01:28:13', '2025-09-15 01:28:13', '2025-09-15 01:28:13', NULL, NULL, NULL),
	(12, 373, 'entrada', 1.00, NULL, '2025-09-15 01:42:39', '2025-09-15 01:42:39', '2025-09-15 01:42:39', NULL, NULL, NULL),
	(13, 373, 'saida', 11.00, NULL, '2025-09-15 01:42:52', '2025-09-15 01:42:52', '2025-09-15 01:42:52', NULL, NULL, NULL),
	(14, 373, 'entrada', 12.00, NULL, '2025-09-15 02:40:15', '2025-09-15 02:40:15', '2025-09-15 02:40:15', NULL, NULL, NULL);

-- Copiando estrutura para tabela gestao_eventos.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.notifications: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.ocorrencias
CREATE TABLE IF NOT EXISTS `ocorrencias` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `tipo` enum('falta','atraso','advertencia','elogio','suspensao','outros') NOT NULL COMMENT 'Tipo da ocorrência',
  `data_ocorrencia` date NOT NULL COMMENT 'Data em que a ocorrência aconteceu',
  `horario_previsto` time DEFAULT NULL COMMENT 'Horário previsto (para atrasos)',
  `horario_real` time DEFAULT NULL COMMENT 'Horário real de chegada (para atrasos)',
  `minutos_atraso` int(11) DEFAULT NULL COMMENT 'Minutos de atraso',
  `titulo` varchar(200) NOT NULL COMMENT 'Título resumido da ocorrência',
  `descricao` text NOT NULL COMMENT 'Descrição detalhada da ocorrência',
  `gravidade` enum('leve','moderada','grave','muito_grave') DEFAULT NULL COMMENT 'Gravidade da ocorrência (para advertências)',
  `medidas_tomadas` text DEFAULT NULL COMMENT 'Medidas disciplinares ou corretivas tomadas',
  `registrado_por` bigint(20) unsigned NOT NULL,
  `funcionario_ciente` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se o funcionário está ciente da ocorrência',
  `data_ciencia` datetime DEFAULT NULL COMMENT 'Data em que o funcionário tomou ciência',
  `justificativa_funcionario` text DEFAULT NULL COMMENT 'Justificativa apresentada pelo funcionário',
  `status` enum('aberta','em_analise','resolvida','arquivada') NOT NULL DEFAULT 'aberta' COMMENT 'Status da ocorrência',
  `data_resolucao` date DEFAULT NULL COMMENT 'Data de resolução da ocorrência',
  `observacoes` text DEFAULT NULL COMMENT 'Observações adicionais',
  `anexos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Caminhos de arquivos anexados' CHECK (json_valid(`anexos`)),
  `impacta_avaliacao` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se impacta na avaliação de desempenho',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ocorrencias_funcionario_id_index` (`funcionario_id`),
  KEY `ocorrencias_tipo_index` (`tipo`),
  KEY `ocorrencias_data_ocorrencia_index` (`data_ocorrencia`),
  KEY `ocorrencias_gravidade_index` (`gravidade`),
  KEY `ocorrencias_status_index` (`status`),
  KEY `ocorrencias_registrado_por_index` (`registrado_por`),
  KEY `idx_funcionario_ocorrencia_status` (`funcionario_id`,`status`),
  CONSTRAINT `ocorrencias_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ocorrencias_registrado_por_foreign` FOREIGN KEY (`registrado_por`) REFERENCES `funcionarios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.ocorrencias: ~0 rows (aproximadamente)
INSERT INTO `ocorrencias` (`id`, `funcionario_id`, `tipo`, `data_ocorrencia`, `horario_previsto`, `horario_real`, `minutos_atraso`, `titulo`, `descricao`, `gravidade`, `medidas_tomadas`, `registrado_por`, `funcionario_ciente`, `data_ciencia`, `justificativa_funcionario`, `status`, `data_resolucao`, `observacoes`, `anexos`, `impacta_avaliacao`, `created_at`, `updated_at`) VALUES
	(1, 5, 'elogio', '2025-03-01', NULL, NULL, NULL, 'Excelente desempenho', 'Funcionário demonstrou excelente desempenho no evento', NULL, NULL, 5, 0, NULL, NULL, 'resolvida', NULL, NULL, NULL, 1, '2025-09-14 01:43:39', '2025-09-14 01:43:39');

-- Copiando estrutura para tabela gestao_eventos.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.password_reset_tokens: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.personal_access_tokens: ~0 rows (aproximadamente)

-- Copiando estrutura para tabela gestao_eventos.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.sessions: ~9 rows (aproximadamente)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('Fki0Kzj5Tz82TLeWYPKLHprpkU602pWjNmfhwQ9p', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWE5vWHdzTHVHRGZtbnlZMDJ2bWRmdmVvRlJlbWdHaFdIb1lmdnBvTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758221307),
	('M1WgEwt0dQgUEtxhMKdyWqipYBIawEepCbz79j54', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidUlFcEVhUTUzeUZvNWZVVlM2QzFGcGxQYTA0SVRmT0xoY3ZZNE5ESyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1758232972),
	('MGNydOdJA87dpVYAG2KF91XCQmCY12veouGTZAK1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEdDV2plZUdoWm1jQzRhTnVZOFhEWHFKTkdGRjJrQTFnTU84bzROUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758221445),
	('nvJrEMOP5CVrwpw3pid32dFtKGFTmQGdUOeurv1X', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic3hMbmJWSWRGN2RaMFprUjBvZ3JLR1NsMmsxRWszTk16Sm9EUE95ZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758223068),
	('T1i8S2Y2GeiFzvpfbCPemWM8tYJ70iVbUAiXE4F0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUlGazRXWU9QZ1VHbDRJZ05mMWZqcHZZRjNtMUNnNFEydnpHbFVuTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758222924),
	('T1l5pMLnkG8BhrRv3JrtlJnBx4oMBC6VzbYjb6Px', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Trae/1.100.3 Chrome/132.0.6834.210 Electron/34.5.1 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUmlnU2xlU1pyQlpZaGxKS0ZYbTMycEc5b3JMTmFwQmlwQUYwY2h3RyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM0OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2dhbGVyaWFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1758232806),
	('TchWgTiOegvtJPfqNxjgeSa3uwDUfBFAMsxjf9gG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidFhuV2xCenM0bVZQOW8zTzl2SDF0SlRjUnFZb2pDZjU4U0ZJRDd3SCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758221172),
	('VhWIFIeBXGK1jcqQMGSr0X7nHfV039SyU4mtZfdf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1F6WGRwN2ozQTJDQUg4QnVVWkl2N3RVVWVoT3M1M2hlaER5QmZvMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758222391),
	('ZKPvlk14dXdTTokHU1uEp9mVVls0qceJ703N7Ue5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; pt-BR) WindowsPowerShell/5.1.26100.6584', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidW00QmRrQ1BTWnFWQmNiSlBUUGF5c3loY1FKeUZlWmc4REY0TlhDViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvZ2FsZXJpYXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1758222084);

-- Copiando estrutura para tabela gestao_eventos.treinamentos
CREATE TABLE IF NOT EXISTS `treinamentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL COMMENT 'Nome do treinamento ou certificação',
  `funcionario_id` bigint(20) unsigned NOT NULL,
  `descricao` text DEFAULT NULL COMMENT 'Descrição do conteúdo do treinamento',
  `tipo` enum('interno','externo','online','presencial','certificacao') NOT NULL COMMENT 'Tipo do treinamento',
  `instituicao` varchar(150) DEFAULT NULL COMMENT 'Instituição que ministrou o treinamento',
  `instrutor` varchar(100) DEFAULT NULL COMMENT 'Nome do instrutor',
  `data_inicio` date NOT NULL COMMENT 'Data de início do treinamento',
  `data_conclusao` date DEFAULT NULL COMMENT 'Data de conclusão do treinamento',
  `carga_horaria` int(11) DEFAULT NULL COMMENT 'Carga horária em horas',
  `status` enum('em_andamento','concluido','cancelado','reprovado') NOT NULL DEFAULT 'em_andamento' COMMENT 'Status do treinamento',
  `nota_final` decimal(4,2) DEFAULT NULL COMMENT 'Nota final obtida (0-10)',
  `certificado_emitido` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se foi emitido certificado',
  `numero_certificado` varchar(100) DEFAULT NULL COMMENT 'Número do certificado',
  `validade_certificado` date DEFAULT NULL COMMENT 'Data de validade do certificado',
  `arquivo_certificado` varchar(255) DEFAULT NULL COMMENT 'Caminho do arquivo do certificado',
  `custo` decimal(10,2) DEFAULT NULL COMMENT 'Custo do treinamento',
  `observacoes` text DEFAULT NULL COMMENT 'Observações adicionais',
  `obrigatorio` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Se é treinamento obrigatório para o cargo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Status do treinamento no sistema',
  PRIMARY KEY (`id`),
  KEY `treinamentos_funcionario_id_index` (`funcionario_id`),
  KEY `treinamentos_tipo_index` (`tipo`),
  KEY `treinamentos_status_index` (`status`),
  KEY `treinamentos_data_inicio_index` (`data_inicio`),
  KEY `treinamentos_data_conclusao_index` (`data_conclusao`),
  KEY `treinamentos_validade_certificado_index` (`validade_certificado`),
  KEY `treinamentos_obrigatorio_index` (`obrigatorio`),
  CONSTRAINT `treinamentos_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.treinamentos: ~7 rows (aproximadamente)
INSERT INTO `treinamentos` (`id`, `nome`, `funcionario_id`, `descricao`, `tipo`, `instituicao`, `instrutor`, `data_inicio`, `data_conclusao`, `carga_horaria`, `status`, `nota_final`, `certificado_emitido`, `numero_certificado`, `validade_certificado`, `arquivo_certificado`, `custo`, `observacoes`, `obrigatorio`, `created_at`, `updated_at`, `ativo`) VALUES
	(1, 'Segurança no Trabalho - NR 5', 5, 'Treinamento básico sobre normas de segurança no trabalho, prevenção de acidentes e uso correto de EPIs.', 'interno', 'Empresa ABC', 'João Silva - Técnico em Segurança do Trabalho', '2025-08-14', '2025-08-15', 8, 'concluido', 8.50, 1, 'NR5-0005', '2026-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(2, 'Primeiros Socorros', 5, 'Capacitação em técnicas básicas de primeiros socorros, RCP e atendimento de emergência.', 'externo', 'Cruz Vermelha', 'Maria Santos - Enfermeira', '2025-07-15', '2025-07-17', 16, 'concluido', 9.00, 1, 'PS-0005', '2027-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(3, 'Segurança no Trabalho - NR 5', 6, 'Treinamento básico sobre normas de segurança no trabalho, prevenção de acidentes e uso correto de EPIs.', 'interno', 'Empresa ABC', 'João Silva - Técnico em Segurança do Trabalho', '2025-08-14', '2025-08-15', 8, 'concluido', 8.50, 1, 'NR5-0006', '2026-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(4, 'Primeiros Socorros', 6, 'Capacitação em técnicas básicas de primeiros socorros, RCP e atendimento de emergência.', 'externo', 'Cruz Vermelha', 'Maria Santos - Enfermeira', '2025-07-15', '2025-07-17', 16, 'concluido', 9.00, 1, 'PS-0006', '2027-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(5, 'Segurança no Trabalho - NR 5', 7, 'Treinamento básico sobre normas de segurança no trabalho, prevenção de acidentes e uso correto de EPIs.', 'interno', 'Empresa ABC', 'João Silva - Técnico em Segurança do Trabalho', '2025-08-14', '2025-08-15', 8, 'concluido', 8.50, 1, 'NR5-0007', '2026-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(6, 'Primeiros Socorros', 7, 'Capacitação em técnicas básicas de primeiros socorros, RCP e atendimento de emergência.', 'externo', 'Cruz Vermelha', 'Maria Santos - Enfermeira', '2025-07-15', '2025-07-17', 16, 'concluido', 9.00, 1, 'PS-0007', '2027-09-13', NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1),
	(7, 'Integração de Novos Funcionários', 5, 'Programa de integração para novos colaboradores.', 'interno', 'Empresa ABC', 'Recursos Humanos', '2025-09-08', NULL, 4, 'em_andamento', NULL, 0, NULL, NULL, NULL, NULL, NULL, 1, '2025-09-13 23:36:11', '2025-09-13 23:36:11', 1);

-- Copiando estrutura para tabela gestao_eventos.uniformes
CREATE TABLE IF NOT EXISTS `uniformes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL COMMENT 'Nome da peça do uniforme (ex: Camisa Social, Calça Preta)',
  `descricao` text DEFAULT NULL COMMENT 'Descrição detalhada da peça',
  `categoria` enum('camisa','calca','sapato','avental','gravata','colete','outros') NOT NULL COMMENT 'Categoria da peça do uniforme',
  `tamanhos_disponiveis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'Array com tamanhos disponíveis (P, M, G, GG, etc.)' CHECK (json_valid(`tamanhos_disponiveis`)),
  `cores_disponiveis` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'Array com cores disponíveis' CHECK (json_valid(`cores_disponiveis`)),
  `material` varchar(100) DEFAULT NULL COMMENT 'Material da peça (algodão, poliéster, etc.)',
  `instrucoes_lavagem` text DEFAULT NULL COMMENT 'Instruções de cuidado e lavagem',
  `preco_unitario` decimal(8,2) DEFAULT NULL COMMENT 'Preço unitário da peça',
  `fornecedor` varchar(100) DEFAULT NULL COMMENT 'Fornecedor da peça',
  `estoque_minimo` int(11) NOT NULL DEFAULT 0 COMMENT 'Estoque mínimo recomendado',
  `ativo` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Se a peça está ativa no sistema',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `uniformes_nome_index` (`nome`),
  KEY `uniformes_categoria_index` (`categoria`),
  KEY `uniformes_ativo_index` (`ativo`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.uniformes: ~20 rows (aproximadamente)
INSERT INTO `uniformes` (`id`, `nome`, `descricao`, `categoria`, `tamanhos_disponiveis`, `cores_disponiveis`, `material`, `instrucoes_lavagem`, `preco_unitario`, `fornecedor`, `estoque_minimo`, `ativo`, `created_at`, `updated_at`) VALUES
	(1, 'Camisa Polo Masculina', 'Camisa polo masculina em piquet, manga curta, com bordado da empresa.', 'camisa', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Azul Marinho\\",\\"Branco\\",\\"Cinza\\"]"', 'Piquet 100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 35.90, 'Uniformes Brasil', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(2, 'Camisa Polo Feminina', 'Camisa polo feminina em piquet, manga curta, com bordado da empresa.', 'camisa', '"[\\"PP\\",\\"P\\",\\"M\\",\\"G\\",\\"GG\\"]"', '"[\\"Azul Marinho\\",\\"Branco\\",\\"Cinza\\"]"', 'Piquet 100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 35.90, 'Uniformes Brasil', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(3, 'Calça Social Masculina', 'Calça social masculina em tecido tropical, corte reto.', 'calca', '"[\\"38\\",\\"40\\",\\"42\\",\\"44\\",\\"46\\",\\"48\\",\\"50\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 89.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(4, 'Calça Social Feminina', 'Calça social feminina em tecido tropical, corte reto.', 'calca', '"[\\"36\\",\\"38\\",\\"40\\",\\"42\\",\\"44\\",\\"46\\",\\"48\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 89.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(5, 'Sapato Social Masculino', 'Sapato social masculino em couro legítimo, solado de borracha.', 'sapato', '"[\\"38\\",\\"39\\",\\"40\\",\\"41\\",\\"42\\",\\"43\\",\\"44\\",\\"45\\"]"', '"[\\"Preto\\",\\"Marrom\\"]"', 'Couro Bovino Legítimo', 'Limpar com pano úmido. Usar graxa para conservar o couro.', 159.90, 'Calçados Executivo', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(6, 'Sapato Social Feminino', 'Sapato social feminino em couro legítimo, salto baixo.', 'sapato', '"[\\"34\\",\\"35\\",\\"36\\",\\"37\\",\\"38\\",\\"39\\",\\"40\\"]"', '"[\\"Preto\\",\\"Marrom\\"]"', 'Couro Bovino Legítimo', 'Limpar com pano úmido. Usar graxa para conservar o couro.', 149.90, 'Calçados Executivo', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(7, 'Avental de Cozinha', 'Avental de cozinha em tecido oxford, com bolso frontal.', 'avental', '"[\\"\\\\u00danico\\"]"', '"[\\"Branco\\",\\"Bege\\"]"', 'Oxford 100% Algodão', 'Lavagem até 60°C. Pode usar alvejante. Passar a ferro em temperatura alta.', 28.90, 'Têxtil Profissional', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(8, 'Gravata Social', 'Gravata social em seda, padrão liso.', 'gravata', '"[\\"\\\\u00danico\\"]"', '"[\\"Azul Marinho\\",\\"Bord\\\\u00f4\\",\\"Cinza\\",\\"Preta\\"]"', '100% Seda', 'Lavagem a seco obrigatória. Não torcer.', 45.90, 'Acessórios Elegante', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(9, 'Colete Social Masculino', 'Colete social masculino em tecido tropical, 4 botões.', 'colete', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 69.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(10, 'Camiseta Básica', 'Camiseta básica em malha, gola redonda, manga curta.', 'outros', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Branco\\",\\"Preto\\",\\"Cinza\\",\\"Azul Marinho\\"]"', '100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 19.90, 'Malhas Conforto', 5, 1, '2025-09-13 23:29:13', '2025-09-13 23:29:13'),
	(11, 'Camisa Polo Masculina', 'Camisa polo masculina em piquet, manga curta, com bordado da empresa.', 'camisa', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Azul Marinho\\",\\"Branco\\",\\"Cinza\\"]"', 'Piquet 100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 35.90, 'Uniformes Brasil', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(12, 'Camisa Polo Feminina', 'Camisa polo feminina em piquet, manga curta, com bordado da empresa.', 'camisa', '"[\\"PP\\",\\"P\\",\\"M\\",\\"G\\",\\"GG\\"]"', '"[\\"Azul Marinho\\",\\"Branco\\",\\"Cinza\\"]"', 'Piquet 100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 35.90, 'Uniformes Brasil', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(13, 'Calça Social Masculina', 'Calça social masculina em tecido tropical, corte reto.', 'calca', '"[\\"38\\",\\"40\\",\\"42\\",\\"44\\",\\"46\\",\\"48\\",\\"50\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 89.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(14, 'Calça Social Feminina', 'Calça social feminina em tecido tropical, corte reto.', 'calca', '"[\\"36\\",\\"38\\",\\"40\\",\\"42\\",\\"44\\",\\"46\\",\\"48\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 89.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(15, 'Sapato Social Masculino', 'Sapato social masculino em couro legítimo, solado de borracha.', 'sapato', '"[\\"38\\",\\"39\\",\\"40\\",\\"41\\",\\"42\\",\\"43\\",\\"44\\",\\"45\\"]"', '"[\\"Preto\\",\\"Marrom\\"]"', 'Couro Bovino Legítimo', 'Limpar com pano úmido. Usar graxa para conservar o couro.', 159.90, 'Calçados Executivo', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(16, 'Sapato Social Feminino', 'Sapato social feminino em couro legítimo, salto baixo.', 'sapato', '"[\\"34\\",\\"35\\",\\"36\\",\\"37\\",\\"38\\",\\"39\\",\\"40\\"]"', '"[\\"Preto\\",\\"Marrom\\"]"', 'Couro Bovino Legítimo', 'Limpar com pano úmido. Usar graxa para conservar o couro.', 149.90, 'Calçados Executivo', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(17, 'Avental de Cozinha', 'Avental de cozinha em tecido oxford, com bolso frontal.', 'avental', '"[\\"\\\\u00danico\\"]"', '"[\\"Branco\\",\\"Bege\\"]"', 'Oxford 100% Algodão', 'Lavagem até 60°C. Pode usar alvejante. Passar a ferro em temperatura alta.', 28.90, 'Têxtil Profissional', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(18, 'Gravata Social', 'Gravata social em seda, padrão liso.', 'gravata', '"[\\"\\\\u00danico\\"]"', '"[\\"Azul Marinho\\",\\"Bord\\\\u00f4\\",\\"Cinza\\",\\"Preta\\"]"', '100% Seda', 'Lavagem a seco obrigatória. Não torcer.', 45.90, 'Acessórios Elegante', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(19, 'Colete Social Masculino', 'Colete social masculino em tecido tropical, 4 botões.', 'colete', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Preto\\",\\"Azul Marinho\\",\\"Cinza\\"]"', 'Tropical 67% Poliéster 33% Viscose', 'Lavagem a seco recomendada. Passar a ferro em temperatura baixa.', 69.90, 'Alfaiataria Premium', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16'),
	(20, 'Camiseta Básica', 'Camiseta básica em malha, gola redonda, manga curta.', 'outros', '"[\\"P\\",\\"M\\",\\"G\\",\\"GG\\",\\"XGG\\"]"', '"[\\"Branco\\",\\"Preto\\",\\"Cinza\\",\\"Azul Marinho\\"]"', '100% Algodão', 'Lavagem até 40°C. Não usar alvejante. Passar a ferro em temperatura média.', 19.90, 'Malhas Conforto', 5, 1, '2025-09-13 23:36:16', '2025-09-13 23:36:16');

-- Copiando estrutura para tabela gestao_eventos.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando dados para a tabela gestao_eventos.users: ~1 rows (aproximadamente)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Danilo', 'admin@admin.com.br', '2025-09-13 07:10:36', '$2y$12$lKzBBH0TBjFelkKDFRrpX.QdbOfj6WoGNF21N/NHU/PzdWz8VoaKK', 'UuWod17FEfrXIau4oVAwVryVoUUUwD7JSApS2qLbsALfDoqPqSbsq8ld9zl4', '2025-09-13 07:10:37', '2025-09-13 07:18:28');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
