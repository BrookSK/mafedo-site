-- =============================================================================
-- Conteúdo de MOCKUP nas obras de exemplo (a substituir pelos dados reais).
--
-- 1) "Arquitetura" das obras passa de "a confirmar" para nomes de escritórios
--    fictícios (os mesmos usados na lista de parceiros da página inicial).
-- 2) A obra comercial de exemplo ganha uma foto de ambiente comercial pronto
--    e a foto da obra em execução fica na galeria.
--
-- Não edita migrations anteriores (regra do projeto). Sem ponto e vírgula
-- dentro dos textos (é o separador de comandos do migrador).
-- =============================================================================

UPDATE projects SET architect = 'Atelier Paralelo Arquitetura'
  WHERE slug = 'apartamento-living-integrado' AND architect = 'Escritório parceiro (a confirmar)';
UPDATE projects SET architect = 'Studio Traço Arquitetos'
  WHERE slug = 'escritorio-corporativo' AND architect = 'Escritório parceiro (a confirmar)';
UPDATE projects SET architect = 'Casa Linha Interiores'
  WHERE slug = 'apartamento-contemporaneo' AND architect = 'Escritório parceiro (a confirmar)';
UPDATE projects SET architect = 'Oficina Nove Arquitetura'
  WHERE slug = 'loja-oscar-freire' AND architect = 'Escritório parceiro (a confirmar)';

UPDATE projects SET main_image = '/assets/images/projetos/comercial.jpg'
  WHERE slug = 'loja-oscar-freire' AND main_image = '/assets/images/obras/obra-em-execucao.jpg';

UPDATE project_images SET sort_order = 2, alt_text = 'Loja durante a execução da obra'
  WHERE image = '/assets/images/obras/obra-em-execucao.jpg'
    AND project_id IN (SELECT id FROM projects WHERE slug = 'loja-oscar-freire');

INSERT INTO project_images (project_id, image, alt_text, sort_order, created_at)
SELECT id, '/assets/images/projetos/comercial.jpg', 'Área de atendimento da loja', 1, NOW()
  FROM projects WHERE slug = 'loja-oscar-freire';
