-- Amplia as coleções sem remover registros existentes.

-- Execute no banco configurado para a aplicação.

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO colecoes (nome, descricao) VALUES ('Por onde começar', 'Uma porta de entrada para o universo de Lovecraft: cultos misteriosos, uma presença vinda do espaço e a arte inquietante de um pintor. Três contos para experimentar diferentes formas de medo e escolher sua próxima leitura.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Por onde começar' AND o.titulo IN ('O Chamado de Cthulhu', 'A Cor que Caiu do Espaço', 'O Modelo de Pickman');

INSERT INTO colecoes (nome, descricao) VALUES ('Além do mundo conhecido', 'Pesquisadores, expedições e relatos fragmentados levam a descobertas que desafiam a história humana. Das geleiras da Antártida às montanhas de Vermont e aos vestígios de um passado remoto, o conhecimento abre caminhos para o desconhecido.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Além do mundo conhecido' AND o.titulo IN ('O Chamado de Cthulhu', 'Nas Montanhas da Loucura', 'O Sussurro nas Trevas', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Horror cósmico: a humanidade diante do desconhecido', 'Entidades adormecidas, fenômenos extraterrestres e civilizações anteriores à humanidade colocam a experiência humana em perspectiva. Uma seleção para explorar o medo de um universo que escapa às nossas medidas e explicações.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Horror cósmico: a humanidade diante do desconhecido' AND o.titulo IN ('O Chamado de Cthulhu', 'Nas Montanhas da Loucura', 'A Cor que Caiu do Espaço', 'O Sussurro nas Trevas', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Mares, abismos e cidades submersas', 'O oceano guarda paisagens e presenças que a superfície mal conhece. Entre o testemunho de um náufrago e a investigação de um culto, estas histórias aproximam o leitor de horrores associados às profundezas.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Mares, abismos e cidades submersas' AND o.titulo IN ('O Chamado de Cthulhu', 'Dagon');

INSERT INTO colecoes (nome, descricao) VALUES ('Ciência nos limites do possível', 'Expedições científicas, matemática, pesquisas e observação encontram fenômenos que desafiam suas ferramentas. Leia como a busca por explicações se transforma em inquietação quando o objeto de estudo ultrapassa o mundo familiar.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Ciência nos limites do possível' AND o.titulo IN ('Nas Montanhas da Loucura', 'A Cor que Caiu do Espaço', 'Sonhos na Casa da Bruxa', 'O Sussurro nas Trevas', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Cultos, bruxaria e saberes proibidos', 'Um culto ligado a Cthulhu, os acontecimentos de Dunwich, os experimentos de Charles Dexter Ward e os sonhos de um estudante aproximam investigação e ocultismo. Histórias em que certos conhecimentos têm consequências difíceis de prever.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Cultos, bruxaria e saberes proibidos' AND o.titulo IN ('O Chamado de Cthulhu', 'O Horror de Dunwich', 'O Caso de Charles Dexter Ward', 'Sonhos na Casa da Bruxa');

INSERT INTO colecoes (nome, descricao) VALUES ('Sonhos, memória e outras realidades', 'Sonhos podem sugerir passagens, recuperar sinais de um tempo remoto ou oferecer uma saída da rotina. Esta coleção reúne narrativas que tornam instável a fronteira entre o que se vive, o que se recorda e o que parece impossível.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Sonhos, memória e outras realidades' AND o.titulo IN ('Sonhos na Casa da Bruxa', 'Azathoth', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Arte, beleza e estranhamento', 'Um pintor de cenas macabras, um narrador que sai de seu isolamento e um homem que procura as estrelas. Três leituras sobre imagens, percepção e o desejo de ultrapassar uma realidade que já não parece suficiente.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Arte, beleza e estranhamento' AND o.titulo IN ('O Modelo de Pickman', 'O Intruso', 'Azathoth');

INSERT INTO colecoes (nome, descricao) VALUES ('Lugares isolados e presenças inquietantes', 'Uma fazenda atingida por um meteorito, uma comunidade isolada, as montanhas de Vermont e um castelo apartado do mundo. Lugares que deixam de ser refúgio quando seus habitantes se deparam com acontecimentos perturbadores.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Lugares isolados e presenças inquietantes' AND o.titulo IN ('A Cor que Caiu do Espaço', 'O Horror de Dunwich', 'O Sussurro nas Trevas', 'O Intruso');

INSERT INTO colecoes (nome, descricao) VALUES ('Identidade, passado e transformação', 'O encontro com um antepassado, a saída de um castelo e um lapso de memória abalam a compreensão que os personagens têm de si mesmos. Leituras em que investigar o passado ou atravessar uma porta muda o sentido da própria identidade.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Identidade, passado e transformação' AND o.titulo IN ('O Caso de Charles Dexter Ward', 'O Intruso', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Ruínas e vestígios de outros tempos', 'Uma paisagem submarina, documentos sobre um culto, uma cidade na Antártida e sinais de uma civilização distante. Relatos que reconstroem o desconhecido a partir de vestígios e descobertas que resistem a explicações tranquilizadoras.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Ruínas e vestígios de outros tempos' AND o.titulo IN ('O Chamado de Cthulhu', 'Nas Montanhas da Loucura', 'Dagon', 'A Sombra Vinda do Tempo');

INSERT INTO colecoes (nome, descricao) VALUES ('Leituras de maior fôlego', 'As quatro novelas deste catálogo para quem deseja permanecer mais tempo em uma investigação. Expedições, pesquisas de família, correspondência e memórias enigmáticas ampliam aos poucos a escala do mistério.')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO colecao_obras (colecao_id, obra_id)
SELECT c.id, o.id FROM colecoes c CROSS JOIN obras o
WHERE c.nome = 'Leituras de maior fôlego' AND o.titulo IN ('Nas Montanhas da Loucura', 'O Caso de Charles Dexter Ward', 'O Sussurro nas Trevas', 'A Sombra Vinda do Tempo');

COMMIT;
