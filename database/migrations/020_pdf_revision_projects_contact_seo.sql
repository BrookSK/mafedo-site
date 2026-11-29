-- =============================================================================
-- Revisão do site institucional (PDF do cliente, nov/2026).
--
-- 1) Projetos ganham a ficha técnica pedida pelo cliente: área de intervenção,
--    escopo, prazo de execução, arquitetura (escritório parceiro), desafio
--    técnico, particularidades da execução e contribuição da Mafedo.
-- 2) Mensagens de contato ganham: tipo de obra, localização/área aproximada e
--    situação do projeto de arquitetura.
-- 3) Obras de exemplo (CONTEÚDO PROVISÓRIO, a substituir pelos dados reais que
--    o cliente vai enviar): uma por segmento, no padrão "Tipo | Bairro".
-- 4) SEO, mensagem automática do WhatsApp e texto dos segmentos sem destacar
--    "reformas pontuais".
--
-- Não edita migrations anteriores (regra do projeto).
-- Atenção: o separador de comandos do migrador é o ponto e vírgula, então os
-- textos abaixo não usam esse caractere.
-- =============================================================================

-- ---------- 1) Ficha técnica dos projetos ----------
ALTER TABLE projects ADD COLUMN area VARCHAR(80) NULL;
ALTER TABLE projects ADD COLUMN scope VARCHAR(255) NULL;
ALTER TABLE projects ADD COLUMN duration VARCHAR(80) NULL;
ALTER TABLE projects ADD COLUMN architect VARCHAR(160) NULL;
ALTER TABLE projects ADD COLUMN challenge_title VARCHAR(180) NULL;
ALTER TABLE projects ADD COLUMN challenge TEXT NULL;
ALTER TABLE projects ADD COLUMN execution_notes TEXT NULL;
ALTER TABLE projects ADD COLUMN contribution TEXT NULL;

-- ---------- 2) Campos do novo formulário de contato ----------
ALTER TABLE contact_messages ADD COLUMN work_type VARCHAR(40) NULL;
ALTER TABLE contact_messages ADD COLUMN location_area VARCHAR(200) NULL;
ALTER TABLE contact_messages ADD COLUMN architecture_project VARCHAR(40) NULL;

-- ---------- 3) Obras de exemplo (provisórias) ----------
-- Residencial
UPDATE projects SET
  title = 'Apartamento | Jardins',
  category = 'Residencial',
  location = 'Jardins, São Paulo',
  area = '220 m²',
  scope = 'Reforma completa com integração de living, jantar e cozinha',
  duration = '5 meses',
  architect = 'Escritório parceiro (a confirmar)',
  short_description = 'Uma intervenção conduzida com atenção à compatibilização dos projetos, integração dos sistemas e precisão na execução dos acabamentos.',
  description = 'Reforma residencial com integração entre estar, jantar e cozinha. O projeto combina painéis em madeira, piso em espinha de peixe e marcenaria sob medida.

Uma intervenção conduzida com atenção à compatibilização dos projetos, integração dos sistemas e precisão na execução dos acabamentos.',
  challenge_title = 'Compatibilização de elétrica, hidráulica e níveis',
  challenge = 'A integração dos ambientes exigiu remanejar pontos elétricos e hidráulicos e corrigir diferenças de nível entre os pisos existentes, sem interferir na estrutura do edifício.',
  execution_notes = 'Execução em apartamento habitado no condomínio, com horários restritos para serviços ruidosos, proteção das áreas comuns e controle rigoroso do transporte de materiais.',
  contribution = 'Planejamento das etapas com a arquitetura, compatibilização das instalações antes da abertura das paredes e acompanhamento técnico diário até a entrega dos acabamentos.',
  characteristics = '',
  featured = 1, sort_order = 1
WHERE slug = 'apartamento-living-integrado';

-- Corporativo
UPDATE projects SET
  title = 'Escritório | Faria Lima',
  category = 'Corporativo',
  location = 'Faria Lima, São Paulo',
  area = '450 m²',
  scope = 'Adequação de layout, estações de trabalho, sala de reunião e área de convivência',
  duration = '10 semanas',
  architect = 'Escritório parceiro (a confirmar)',
  short_description = 'Adequação de ambiente corporativo com estações de trabalho, sala de reunião envidraçada e área de convivência.',
  description = 'Execução de ambiente corporativo com estações de trabalho, sala de reunião envidraçada e área de convivência. Ripados em madeira, iluminação técnica e jardim vertical compõem um espaço funcional e alinhado à identidade da empresa.',
  challenge_title = 'Infraestrutura elétrica e de dados sob prazo curto',
  challenge = 'O cronograma precisava respeitar a data de mudança da empresa, com nova infraestrutura elétrica, de dados e de ar-condicionado integrada ao forro e ao piso elevado.',
  execution_notes = 'Obra em edifício comercial com regras de condomínio para horários, carga e descarga e uso de elevadores, exigindo logística planejada semana a semana.',
  contribution = 'Gestão integrada de suprimentos, frentes de trabalho simultâneas e controle de cronograma com reuniões semanais junto ao cliente e à arquitetura.',
  characteristics = '',
  featured = 1, sort_order = 2
WHERE slug = 'escritorio-corporativo';

-- Residencial (segundo exemplo, fora do destaque da página inicial)
UPDATE projects SET
  title = 'Apartamento | Vila Nova Conceição',
  category = 'Residencial',
  location = 'Vila Nova Conceição, São Paulo',
  area = '140 m²',
  scope = 'Marcenaria, revestimentos e iluminação',
  duration = '4 meses',
  architect = 'Escritório parceiro (a confirmar)',
  short_description = 'Reforma residencial com marcenaria sob medida, prateleiras suspensas e iluminação de destaque.',
  description = 'Reforma residencial com soluções personalizadas: marcenaria sob medida, prateleiras suspensas, revestimentos especiais e iluminação de destaque, criando ambientes acolhedores e funcionais.',
  challenge_title = 'Fixação de prateleiras suspensas e iluminação embutida',
  challenge = 'As prateleiras suspensas exigiram reforço das paredes e alinhamento milimétrico com a marcenaria e com os pontos de iluminação embutidos.',
  execution_notes = 'Sequência de serviços definida para proteger os acabamentos já instalados e evitar retrabalho entre marcenaria, elétrica e pintura.',
  contribution = 'Detalhamento executivo junto ao marceneiro, gabaritos de fixação e conferência de prumo e nível em cada etapa.',
  characteristics = '',
  featured = 0, sort_order = 4
WHERE slug = 'apartamento-contemporaneo';

-- Comercial (novo exemplo, usa a foto de obra em execução até chegarem as fotos reais)
INSERT IGNORE INTO projects
(title, slug, short_description, description, main_image, category, location, area, scope, duration, architect,
 challenge_title, challenge, execution_notes, contribution, characteristics, featured, sort_order, status, created_at) VALUES
('Loja | Oscar Freire', 'loja-oscar-freire',
 'Reforma de espaço comercial alinhando a operação da loja à identidade da marca.',
 'Reforma de loja de rua com nova fachada, vitrine, iluminação cênica e áreas de atendimento e estoque reorganizadas.

Uma intervenção conduzida com atenção à compatibilização dos projetos, integração dos sistemas e precisão na execução dos acabamentos.',
 '/assets/images/obras/obra-em-execucao.jpg', 'Comercial', 'Jardins, São Paulo', '180 m²',
 'Fachada, vitrine, iluminação cênica, atendimento e estoque', '8 semanas', 'Escritório parceiro (a confirmar)',
 'Prazo de inauguração e instalações sob o piso',
 'A data de inauguração estava definida antes do início da obra e a nova distribuição exigia passar instalações elétricas e de dados sob o piso existente.',
 'Execução com a rua em funcionamento, controle de ruído e de entulho e aprovações junto à administração local.',
 'Cronograma reverso a partir da inauguração, compras antecipadas dos itens de maior prazo e vistorias de qualidade antes da montagem do mobiliário.',
 '', 1, 3, 1, NOW());

INSERT INTO project_images (project_id, image, alt_text, sort_order, created_at)
SELECT id, '/assets/images/obras/obra-em-execucao.jpg', 'Obra em execução', 1, NOW() FROM projects WHERE slug = 'loja-oscar-freire';

-- ---------- 4) Segmentos: textos sem destacar "reformas pontuais" ----------
UPDATE services SET
  description = 'Reformas e soluções personalizadas, com atenção aos detalhes, à funcionalidade e à qualidade dos acabamentos.

Executamos intervenções de diferentes portes e níveis de complexidade, com planejamento, acompanhamento técnico e controle de cronograma.'
WHERE slug = 'obras-residenciais';

-- ---------- 5) SEO e WhatsApp ----------
UPDATE settings SET setting_value = 'Mafedo Engenharia | Reformas de Alto Padrão em São Paulo'
  WHERE setting_key = 'seo_site_title';
UPDATE settings SET setting_value = 'Engenharia e execução de reformas de alto padrão em São Paulo. Há nove anos transformando projetos de arquitetura em espaços residenciais, corporativos e comerciais.'
  WHERE setting_key = 'seo_meta_description';
UPDATE settings SET setting_value = 'reforma de alto padrão, engenharia, execução de obras, obras residenciais, obras corporativas, obras comerciais, arquitetura, São Paulo, Mafedo'
  WHERE setting_key = 'seo_keywords';
UPDATE settings SET setting_value = 'Olá! Conheci a Mafedo Engenharia pelo site e gostaria de conversar sobre a minha obra.'
  WHERE setting_key = 'whatsapp_message';
