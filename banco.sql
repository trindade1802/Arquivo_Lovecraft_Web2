-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: lovecraft_export
-- ------------------------------------------------------
-- Server version	8.4.13

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categorias`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Contos'),(3,'Fragmentos'),(2,'Novelas');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `colecao_obras`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `colecao_obras` (
  `colecao_id` int unsigned NOT NULL,
  `obra_id` int unsigned NOT NULL,
  PRIMARY KEY (`colecao_id`,`obra_id`),
  KEY `fk_vinculo_obra` (`obra_id`),
  CONSTRAINT `fk_vinculo_colecao` FOREIGN KEY (`colecao_id`) REFERENCES `colecoes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vinculo_obra` FOREIGN KEY (`obra_id`) REFERENCES `obras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `colecao_obras`
--

LOCK TABLES `colecao_obras` WRITE;
/*!40000 ALTER TABLE `colecao_obras` DISABLE KEYS */;
INSERT INTO `colecao_obras` VALUES (1,1),(2,1),(3,1),(4,1),(6,1),(11,1),(2,2),(3,2),(5,2),(11,2),(12,2),(1,3),(3,3),(5,3),(9,3),(4,4),(11,4),(6,5),(9,5),(6,6),(10,6),(12,6),(5,7),(6,7),(7,7),(2,8),(3,8),(5,8),(9,8),(12,8),(1,9),(8,9),(8,10),(9,10),(10,10),(7,11),(8,11),(2,12),(3,12),(5,12),(7,12),(10,12),(11,12),(12,12);
/*!40000 ALTER TABLE `colecao_obras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `colecoes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `colecoes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `colecoes`
--

LOCK TABLES `colecoes` WRITE;
/*!40000 ALTER TABLE `colecoes` DISABLE KEYS */;
INSERT INTO `colecoes` VALUES (1,'Por onde começar','Uma porta de entrada para o universo de Lovecraft: cultos misteriosos, uma presença vinda do espaço e a arte inquietante de um pintor. Três contos para experimentar diferentes formas de medo e escolher sua próxima leitura.'),(2,'Além do mundo conhecido','Pesquisadores, expedições e relatos fragmentados levam a descobertas que desafiam a história humana. Das geleiras da Antártida às montanhas de Vermont e aos vestígios de um passado remoto, o conhecimento abre caminhos para o desconhecido.'),(3,'Horror cósmico: a humanidade diante do desconhecido','Entidades adormecidas, fenômenos extraterrestres e civilizações anteriores à humanidade colocam a experiência humana em perspectiva. Uma seleção para explorar o medo de um universo que escapa às nossas medidas e explicações.'),(4,'Mares, abismos e cidades submersas','O oceano guarda paisagens e presenças que a superfície mal conhece. Entre o testemunho de um náufrago e a investigação de um culto, estas histórias aproximam o leitor de horrores associados às profundezas.'),(5,'Ciência nos limites do possível','Expedições científicas, matemática, pesquisas e observação encontram fenômenos que desafiam suas ferramentas. Leia como a busca por explicações se transforma em inquietação quando o objeto de estudo ultrapassa o mundo familiar.'),(6,'Cultos, bruxaria e saberes proibidos','Um culto ligado a Cthulhu, os acontecimentos de Dunwich, os experimentos de Charles Dexter Ward e os sonhos de um estudante aproximam investigação e ocultismo. Histórias em que certos conhecimentos têm consequências difíceis de prever.'),(7,'Sonhos, memória e outras realidades','Sonhos podem sugerir passagens, recuperar sinais de um tempo remoto ou oferecer uma saída da rotina. Esta coleção reúne narrativas que tornam instável a fronteira entre o que se vive, o que se recorda e o que parece impossível.'),(8,'Arte, beleza e estranhamento','Um pintor de cenas macabras, um narrador que sai de seu isolamento e um homem que procura as estrelas. Três leituras sobre imagens, percepção e o desejo de ultrapassar uma realidade que já não parece suficiente.'),(9,'Lugares isolados e presenças inquietantes','Uma fazenda atingida por um meteorito, uma comunidade isolada, as montanhas de Vermont e um castelo apartado do mundo. Lugares que deixam de ser refúgio quando seus habitantes se deparam com acontecimentos perturbadores.'),(10,'Identidade, passado e transformação','O encontro com um antepassado, a saída de um castelo e um lapso de memória abalam a compreensão que os personagens têm de si mesmos. Leituras em que investigar o passado ou atravessar uma porta muda o sentido da própria identidade.'),(11,'Ruínas e vestígios de outros tempos','Uma paisagem submarina, documentos sobre um culto, uma cidade na Antártida e sinais de uma civilização distante. Relatos que reconstroem o desconhecido a partir de vestígios e descobertas que resistem a explicações tranquilizadoras.'),(12,'Leituras de maior fôlego','As quatro novelas deste catálogo para quem deseja permanecer mais tempo em uma investigação. Expedições, pesquisas de família, correspondência e memórias enigmáticas ampliam aos poucos a escala do mistério.');
/*!40000 ALTER TABLE `colecoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lista_obras`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lista_obras` (
  `lista_id` int unsigned NOT NULL,
  `obra_id` int unsigned NOT NULL,
  `estado` enum('quero_ler','lendo','lido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'quero_ler',
  PRIMARY KEY (`lista_id`,`obra_id`),
  KEY `fk_item_obra` (`obra_id`),
  CONSTRAINT `fk_item_lista` FOREIGN KEY (`lista_id`) REFERENCES `listas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_item_obra` FOREIGN KEY (`obra_id`) REFERENCES `obras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lista_obras`
--

LOCK TABLES `lista_obras` WRITE;
/*!40000 ALTER TABLE `lista_obras` DISABLE KEYS */;
/*!40000 ALTER TABLE `lista_obras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `listas`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `listas` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int unsigned NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`,`nome`),
  CONSTRAINT `fk_lista_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `listas`
--

LOCK TABLES `listas` WRITE;
/*!40000 ALTER TABLE `listas` DISABLE KEYS */;
/*!40000 ALTER TABLE `listas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `obras`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `obras` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `categoria_id` int unsigned NOT NULL,
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sinopse` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ano` smallint unsigned NOT NULL,
  `imagem` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_obra_categoria` (`categoria_id`),
  CONSTRAINT `fk_obra_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `obras`
--

LOCK TABLES `obras` WRITE;
/*!40000 ALTER TABLE `obras` DISABLE KEYS */;
INSERT INTO `obras` VALUES (1,1,'O Chamado de Cthulhu','Documentos deixados por um professor aproximam o narrador de um culto que venera uma entidade adormecida sob o oceano.',1928,'capa_cthulhu.jpg'),(2,2,'Nas Montanhas da Loucura','Uma expedição científica à Antártida encontra vestígios de uma cidade antiga e evidências de uma história anterior à humanidade.',1936,'capa_montanhas.jpg'),(3,1,'A Cor que Caiu do Espaço','Após a queda de um meteorito, uma fazenda é tomada por uma presença que altera as plantas, os animais e a vida de seus moradores.',1927,'capa_cor.jpg'),(4,1,'Dagon','Um náufrago à deriva encontra uma paisagem submarina exposta e vê algo que o assombra desde então.',1919,'capa_dagon.jpg'),(5,1,'O Horror de Dunwich','O nascimento de Wilbur Whateley dá início a uma série de acontecimentos estranhos em uma comunidade isolada.',1929,'capa_dunwich.jpg'),(6,2,'O Caso de Charles Dexter Ward','Um jovem de Providence pesquisa um antepassado e mergulha em experimentos que inquietam o médico de sua família.',1941,'capa_dexter.jpg'),(7,1,'Sonhos na Casa da Bruxa','Um estudante de matemática aluga um quarto em uma casa antiga, onde seus sonhos parecem atravessar as fronteiras do espaço.',1933,'capa_bruxa.jpg'),(8,2,'O Sussurro nas Trevas','Cartas entre um pesquisador e um morador de Vermont relatam descobertas sobre seres escondidos nas montanhas.',1931,'capa_sussurro.jpg'),(9,1,'O Modelo de Pickman','O narrador recorda uma visita ao ateliê de um pintor cujos quadros macabros parecem detalhados demais para virem apenas da imaginação.',1927,'capa_pickman.jpg'),(10,1,'O Intruso','Criado em isolamento, o narrador deixa o castelo em que vive e encontra uma festa que altera sua compreensão de si mesmo.',1926,'capa_intruso.jpg'),(11,3,'Azathoth','Neste fragmento, um homem preso à rotina volta seu olhar para as estrelas e encontra uma passagem para além da cidade.',1938,'capa_azathoth.jpg'),(12,2,'A Sombra Vinda do Tempo','Após um lapso de memória, um professor começa a reconhecer nos sonhos sinais de uma civilização distante no tempo.',1936,'capa_sombra.jpg');
/*!40000 ALTER TABLE `obras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recuperacoes_senha`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recuperacoes_senha` (
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `usuario_id` int unsigned NOT NULL,
  `expira_em` datetime NOT NULL,
  PRIMARY KEY (`token_hash`),
  KEY `fk_recuperacao_usuario` (`usuario_id`),
  KEY `idx_recuperacao_expiracao` (`expira_em`),
  CONSTRAINT `fk_recuperacao_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recuperacoes_senha`
--

LOCK TABLES `recuperacoes_senha` WRITE;
/*!40000 ALTER TABLE `recuperacoes_senha` DISABLE KEYS */;
/*!40000 ALTER TABLE `recuperacoes_senha` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(254) COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `papel` enum('leitor','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'leitor',
  `versao_sessao` int unsigned NOT NULL DEFAULT '1',
  `aceitou_termos_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01  0:32:22
