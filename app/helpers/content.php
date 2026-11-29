<?php

declare(strict_types=1);

use App\Models\Setting;

/**
 * Conteúdo editável do site (textos e imagens de todas as páginas).
 *
 * Este arquivo define, em um só lugar:
 *  - as páginas e seções que aparecem em Painel > Textos e imagens do site;
 *  - os campos de cada seção (tipo, rótulo, dica);
 *  - o texto/imagem PADRÃO de cada campo.
 *
 * O que o administrador salva no painel fica na tabela `settings` com a chave
 * "content.{pagina}.{campo}". Enquanto um campo não for editado (ou se voltar
 * a ser igual ao padrão), o site usa o padrão definido aqui.
 *
 * Seções com 'repeat' viram uma lista de itens (ex.: depoimentos). Um item com
 * o primeiro campo vazio não aparece no site, então dá para "apagar" um item
 * só limpando o primeiro campo no painel.
 *
 * Revisão do PDF do cliente (nov/2026): depoimentos, escritórios parceiros,
 * história, marcos, cargos dos sócios e fotos de equipe/método são MOCKUP,
 * à espera do conteúdo real do cliente (marcados com "mockup" abaixo).
 */

if (!function_exists('content_schema')) {
    function content_schema(): array
    {
        static $schema = null;
        if ($schema !== null) {
            return $schema;
        }

        $f = static fn (string $type, string $label, string $default = '', string $hint = ''): array =>
            ['type' => $type, 'label' => $label, 'default' => $default, 'hint' => $hint];

        $img = '/assets/images/obras/';
        $mock = 'Conteúdo provisório: substitua pelo texto real.';

        $schema = [
            // =================================================================
            'geral' => [
                'label' => 'Geral (todas as páginas)',
                'intro' => 'Itens usados em várias páginas: menu, assinatura, números, método de trabalho, padrão Mafedo, missão e valores, responsabilidade técnica, faixa de contato, rodapé e aviso de cookies. Telefone, e-mail, endereço, logos e WhatsApp ficam em Configurações.',
                'sections' => [
                    'menu' => ['label' => 'Menu do topo', 'hint' => 'Deixe um item vazio para escondê-lo. A logo sempre leva à página inicial.', 'fields' => [
                        'nav_home'     => $f('text', 'Item "Início"', '', 'Vazio por padrão: a logo já leva ao início.'),
                        'nav_about'    => $f('text', 'Item "Sobre nós"', 'Sobre nós'),
                        'nav_services' => $f('text', 'Item "Expertise" (segmentos)', 'Expertise'),
                        'nav_projects' => $f('text', 'Item "Portfólio"', 'Portfólio'),
                        'nav_method'   => $f('text', 'Item "Método Mafedo"', 'Método Mafedo'),
                        'nav_contact'  => $f('text', 'Item "Contato"', 'Contato'),
                        'nav_cta'      => $f('text', 'Botão de destaque', 'Converse sobre sua obra'),
                    ]],
                    'assinatura' => ['label' => 'Assinatura da marca', 'fields' => [
                        'tagline' => $f('text', 'Assinatura', 'Compromisso, qualidade e confiança', 'Aparece no topo da página inicial e no rodapé.'),
                    ]],
                    'numeros' => ['label' => 'Números', 'hint' => 'Aparecem só na página inicial, logo abaixo do banner.', 'fields' => [
                        'numbers_image'   => $f('image', 'Imagem ao lado dos números', $img . 'residencial-estar-02.jpg', 'De preferência uma foto vertical (em pé).'),
                        'numbers_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Nossa trajetória'),
                        'numbers_title'   => $f('text', 'Título', 'Experiência construída obra a obra.'),
                    ]],
                    'numeros_itens' => ['label' => 'Números (itens)', 'repeat' => 4, 'prefix' => 'number',
                        'hint' => 'O 4º item fica livre para um número opcional (metragem executada, escritórios parceiros, indicações, satisfação).',
                        'fields' => [
                            'value' => $f('text', 'Número em destaque', '', 'Ex.: 9, +400. Deixe vazio para esconder o item.'),
                            'label' => $f('text', 'Legenda'),
                            'text'  => $f('textarea', 'Descrição curta'),
                        ],
                        'defaults' => [
                            ['value' => '9', 'label' => 'anos de atuação', 'text' => 'Trajetória construída em obras de diferentes portes e níveis de complexidade.'],
                            ['value' => '+400', 'label' => 'projetos entregues', 'text' => 'Residências, escritórios e espaços comerciais executados pela nossa equipe.'],
                            ['value' => '3', 'label' => 'segmentos de atuação', 'text' => 'Residencial, corporativo e comercial.'],
                        ],
                    ],
                    'metodo' => ['label' => 'Nosso método de trabalho', 'hint' => 'Resumo na página inicial e versão completa (com fotos) na página Método Mafedo.', 'fields' => [
                        'method_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Nosso método de trabalho'),
                        'method_title'   => $f('text', 'Título', 'Da viabilidade ao pós-obra.'),
                        'method_text'    => $f('textarea', 'Texto', 'Seis etapas que organizam cada obra e dão previsibilidade a clientes e arquitetos.'),
                        'method_btn'     => $f('text', 'Botão (página inicial)', 'Conheça o Método Mafedo'),
                    ]],
                    'metodo_itens' => ['label' => 'Etapas do método (itens)', 'repeat' => 6, 'prefix' => 'step',
                        'hint' => 'As fotos aparecem na página Método Mafedo. As atuais são ilustrativas (mockup): troque por fotos internas reais de planejamento, equipe em obra, suprimentos, inspeções, reuniões e entrega.',
                        'fields' => [
                            'title' => $f('text', 'Título', '', 'Deixe vazio para esconder a etapa.'),
                            'text'  => $f('textarea', 'Texto'),
                            'image' => $f('image', 'Foto da etapa (opcional)'),
                        ],
                        'defaults' => [
                            ['title' => 'Planejamento e viabilidade', 'text' => 'Análise de escopo, projetos, orçamento, interferências e cronograma antes do início da execução.', 'image' => '/assets/images/site/about-approach.jpg'],
                            ['title' => 'Gestão técnica da execução', 'text' => 'Acompanhamento das equipes, controle dos serviços, compatibilização e resolução de interferências.', 'image' => '/assets/images/site/home-intro.jpg'],
                            ['title' => 'Gestão de suprimentos', 'text' => 'Integração entre compras, fornecedores, materiais e necessidades do cronograma.', 'image' => '/assets/images/projetos/logistica.jpg'],
                            ['title' => 'Controle da qualidade', 'text' => 'Inspeções, procedimentos executivos, registros e acompanhamento dos padrões de acabamento.', 'image' => '/assets/images/site/services-segments.jpg'],
                            ['title' => 'Transparência e comunicação', 'text' => 'Informações sobre evolução da obra, custos, prazos e decisões necessárias ao longo da execução.', 'image' => $img . 'corporativo-escritorio.jpg'],
                            ['title' => 'Entrega e pós-obra', 'text' => 'Vistorias finais, tratamento de pendências, orientações de manutenção e suporte conforme contrato.', 'image' => $img . 'residencial-living-02.jpg'],
                        ],
                    ],
                    'diferenciais' => ['label' => 'O padrão Mafedo', 'hint' => 'Aparece na página Sobre nós.', 'fields' => [
                        'diff_eyebrow' => $f('text', 'Texto pequeno acima do título', 'O padrão Mafedo'),
                        'diff_title'   => $f('text', 'Título', 'O que sustenta cada entrega.'),
                    ]],
                    'diferenciais_itens' => ['label' => 'O padrão Mafedo (itens)', 'repeat' => 6, 'prefix' => 'diff',
                        'fields' => [
                            'title'   => $f('text', 'Título', '', 'Deixe vazio para esconder o item.'),
                            'icon'    => $f('icon', 'Ícone'),
                            'summary' => $f('textarea', 'Resumo (usado se o texto ficar vazio)'),
                            'text'    => $f('textarea', 'Texto', '', 'Prefira textos curtos (uma ou duas frases) para os blocos ficarem alinhados.'),
                        ],
                        'defaults' => [
                            ['title' => 'Equipe técnica multidisciplinar', 'icon' => 'people',
                             'summary' => 'Engenharia, arquitetura e execução integradas.',
                             'text' => 'Profissionais de engenharia, arquitetura e execução atuando de forma integrada em todas as etapas da obra.'],
                            ['title' => 'Gerenciamento de obras', 'icon' => 'gerenciamento',
                             'summary' => 'Planejamento, acompanhamento técnico e controle de custos.',
                             'text' => 'Planejamento, acompanhamento técnico e controle de custos, com decisões registradas e compartilhadas.'],
                            ['title' => 'Gestão e controle de cronograma', 'icon' => 'clock',
                             'summary' => 'Cronogramas planejados e acompanhados de perto.',
                             'text' => 'Cronogramas detalhados e acompanhados semana a semana, com ajustes antecipados quando necessário.'],
                            ['title' => 'Gestão integrada de suprimentos', 'icon' => 'logistica',
                             'summary' => 'Materiais e equipes no momento certo.',
                             'text' => 'Compras, fornecedores e entregas alinhados ao cronograma, com menos interrupções na obra.'],
                            ['title' => 'Rigor técnico na execução', 'icon' => 'expertise',
                             'summary' => 'Procedimentos executivos e inspeções.',
                             'text' => 'Procedimentos executivos, inspeções e conferência de cada etapa antes de seguir para a próxima.'],
                            ['title' => 'Atendimento personalizado', 'icon' => 'shield',
                             'summary' => 'Um interlocutor técnico do início ao fim.',
                             'text' => 'Um interlocutor técnico acompanha cliente e arquitetura do primeiro contato até o pós-obra.'],
                        ],
                    ],
                    'mvv' => ['label' => 'Missão, visão e valores', 'hint' => 'Aparece só na página Sobre nós.', 'fields' => [
                        'mvv_eyebrow' => $f('text', 'Texto pequeno acima do título', 'O que nos guia'),
                        'mvv_title'   => $f('text', 'Título', 'Missão, visão e valores.'),
                        'mission'     => $f('textarea', 'Missão', 'Materializar projetos com excelência técnica, gestão responsável e respeito às expectativas de cada cliente.'),
                        'vision'      => $f('textarea', 'Visão', 'Consolidar-se como referência em engenharia e execução de obras de alto padrão, reconhecida pela consistência de suas entregas.'),
                        'values'      => $f('textarea', 'Valores', 'Ética, transparência, responsabilidade técnica, respeito à arquitetura, precisão executiva e compromisso com as pessoas.'),
                    ]],
                    'credenciais' => ['label' => 'Responsabilidade técnica e certificações', 'hint' => 'Aparece na página Método Mafedo e no rodapé (só o registro).', 'fields' => [
                        'cred_title'     => $f('text', 'Título', 'Responsabilidade técnica'),
                        'cred_text'      => $f('textarea', 'Texto', 'As obras são conduzidas por engenheiro responsável, com Anotação de Responsabilidade Técnica (ART) conforme o escopo contratado.', $mock),
                        'crea'           => $f('text', 'Registro no CREA', '', 'Ex.: CREA-SP nº 0000000000. Vazio = não aparece. Preencha só com o número real.'),
                        'certifications' => $f('textarea', 'Certificações e associações', '', 'Uma por linha. Vazio = não aparece. Preencha só com dados reais.'),
                    ]],
                    'cta' => ['label' => 'Faixa de contato (fim das páginas)', 'fields' => [
                        'cta_eyebrow'  => $f('text', 'Texto pequeno acima do título', 'Atendimento'),
                        'cta_title'    => $f('text', 'Título', 'Seu próximo projeto começa aqui.'),
                        'cta_text'     => $f('text', 'Subtítulo', 'Conte-nos sobre a sua obra. Nossa equipe retorna para entender o projeto e os próximos passos.'),
                        'cta_message'  => $f('text', 'Botão principal (formulário)', 'Converse sobre sua obra'),
                        'cta_whatsapp' => $f('text', 'Botão WhatsApp', 'WhatsApp'),
                        'cta_instagram'=> $f('text', 'Botão Instagram', '', 'Vazio por padrão (botões mais discretos). Preencha para exibir.'),
                    ]],
                    'rodape' => ['label' => 'Rodapé', 'fields' => [
                        'footer_text'     => $f('textarea', 'Texto abaixo da logo', 'Engenharia e execução de obras de alto padrão em São Paulo.'),
                        'footer_col1'     => $f('text', 'Título da coluna 1', 'Institucional'),
                        'footer_col2'     => $f('text', 'Título da coluna 2', 'Expertise'),
                        'footer_col3'     => $f('text', 'Título da coluna 3', 'Contato'),
                        'footer_cta'      => $f('text', 'Link de contato', 'Converse sobre sua obra'),
                        'footer_rights'   => $f('text', 'Texto de direitos', 'Todos os direitos reservados.'),
                        'footer_admin'    => $f('text', 'Link do painel (discreto)', 'Acesso da equipe', 'Leva ao painel administrativo. Deixe vazio para esconder.'),
                    ]],
                    'cookies' => ['label' => 'Aviso de cookies', 'fields' => [
                        'cookie_text'   => $f('textarea', 'Texto', 'Usamos cookies essenciais para o funcionamento do site e, com a sua autorização, cookies de medição de audiência. Saiba mais na Política de Privacidade.', 'As palavras "Política de Privacidade" viram link automaticamente. A medição (Google Analytics) só é carregada depois de "Aceitar".'),
                        'cookie_accept' => $f('text', 'Botão aceitar', 'Aceitar'),
                        'cookie_reject' => $f('text', 'Botão rejeitar', 'Apenas essenciais'),
                    ]],
                ],
            ],

            // =================================================================
            'home' => [
                'label' => 'Página inicial',
                'url' => '/',
                'intro' => 'Ordem da página: abertura, números, portfólio selecionado, expertise, método de trabalho, apresentação da Mafedo, parceria com arquitetos, depoimentos e convite para atendimento.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Mafedo Engenharia | Reformas de Alto Padrão em São Paulo'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Engenharia e execução de reformas de alto padrão em São Paulo. Há nove anos transformando projetos de arquitetura em espaços residenciais, corporativos e comerciais.'),
                    ]],
                    'hero' => ['label' => 'Abertura (banner principal)', 'fields' => [
                        'hero_image'     => $f('image', 'Imagem de fundo', $img . 'residencial-estar-01.jpg', 'Use uma foto horizontal, de pelo menos 1600 px de largura.'),
                        'hero_eyebrow'   => $f('text', 'Texto pequeno acima do título', 'Engenharia de alto padrão | São Paulo'),
                        'hero_title'     => $f('text', 'Título', 'Precisão na execução. Excelência em cada detalhe.'),
                        'hero_subtitle'  => $f('textarea', 'Subtítulo', 'Há nove anos transformando projetos de arquitetura em espaços de alto padrão, com rigor técnico, gestão estruturada e respeito a cada detalhe.'),
                        'hero_btn1'      => $f('text', 'Botão principal (portfólio)', 'Conheça nossas obras'),
                        'hero_btn2'      => $f('text', 'Botão secundário (WhatsApp)', 'Converse com nossa equipe'),
                    ]],
                    'atalhos' => ['label' => 'Barra de atalhos (rodapé do banner)', 'hint' => 'Cada item leva direto à seção da própria página inicial. Deixe vazio para esconder. No celular a barra não aparece.', 'fields' => [
                        'jump_projects' => $f('text', 'Atalho para "Portfólio"', 'Portfólio'),
                        'jump_services' => $f('text', 'Atalho para "Expertise"', 'Expertise'),
                        'jump_method'   => $f('text', 'Atalho para "Método"', 'Método'),
                        'jump_about'    => $f('text', 'Atalho para "A Mafedo"', 'A Mafedo'),
                        'jump_contact'  => $f('text', 'Atalho para "Contato"', 'Contato'),
                    ]],
                    'portfolio' => ['label' => 'Portfólio selecionado', 'hint' => 'As obras vêm de Projetos (as marcadas como "Destacar na Home"). O ideal é uma por segmento.', 'fields' => [
                        'projects_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Obras realizadas'),
                        'projects_title'   => $f('text', 'Título', 'Portfólio selecionado.'),
                        'projects_text'    => $f('textarea', 'Texto', 'Uma obra por segmento, com o desafio técnico que cada uma exigiu.'),
                        'challenge_label'  => $f('text', 'Rótulo do desafio', 'Desafio'),
                        'projects_btn'     => $f('text', 'Botão', 'Explore nosso portfólio'),
                    ]],
                    'segmentos' => ['label' => 'Nossa expertise', 'hint' => 'A lista vem de Serviços (os marcados como "Destacar na Home").', 'fields' => [
                        'services_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Nossa expertise'),
                        'services_title'   => $f('text', 'Título', 'Residencial, corporativo e comercial.'),
                    ]],
                    'sobre' => ['label' => 'Apresentação da Mafedo', 'fields' => [
                        'about_image'   => $f('image', 'Imagem', $img . 'residencial-living-02.jpg'),
                        'about_eyebrow' => $f('text', 'Texto pequeno acima do título', 'A Mafedo'),
                        'about_title'   => $f('text', 'Título', 'Engenharia que valoriza cada detalhe'),
                        'about_text'    => $f('textarea', 'Texto', "Com nove anos de atuação e mais de 400 projetos entregues, a Mafedo Engenharia consolidou sua trajetória no mercado de construção e reformas, atuando nos segmentos residencial, corporativo e comercial.\n\nAcreditamos que uma obra de excelência começa muito antes da execução. Ela nasce de um planejamento criterioso, da integração entre profissionais e da atenção dedicada a cada decisão ao longo do processo.\n\nUnimos conhecimento técnico, gestão estruturada e sensibilidade para compreender as particularidades de cada projeto, respeitando sua essência arquitetônica e as expectativas de nossos clientes.\n\nMais do que executar obras, construímos relações de confiança e entregamos espaços que refletem a qualidade, o cuidado e a responsabilidade presentes em nossa forma de trabalhar.", 'Deixe uma linha em branco para separar parágrafos.'),
                        'about_btn'     => $f('text', 'Botão', 'Sobre nós'),
                    ]],
                    'arquitetos' => ['label' => 'Parceria com arquitetos', 'fields' => [
                        'arch_image'    => $f('image', 'Imagem', $img . 'residencial-living-01.jpg', 'Sugestão: foto de obra feita com escritório parceiro.'),
                        'arch_eyebrow'  => $f('text', 'Texto pequeno acima do título', 'Para arquitetos e designers de interiores'),
                        'arch_title'    => $f('text', 'Título', 'Grandes projetos merecem uma execução à altura.'),
                        'arch_text'     => $f('textarea', 'Texto', "A Mafedo Engenharia atua em parceria com arquitetos e designers de interiores, compreendendo a importância de preservar a identidade, a intenção e os detalhes de cada projeto.\n\nNossa atuação integra conhecimento técnico, planejamento, comunicação e precisão executiva, proporcionando aos profissionais de arquitetura a segurança de contar com uma equipe comprometida com a materialização de suas ideias.", 'Deixe uma linha em branco para separar parágrafos.'),
                        'arch_btn'      => $f('text', 'Botão', 'Vamos construir essa parceria?'),
                        'partners_title'=> $f('text', 'Título dos escritórios parceiros', 'Escritórios parceiros'),
                    ]],
                    'parceiros_itens' => ['label' => 'Escritórios parceiros (itens)', 'repeat' => 8, 'prefix' => 'partner',
                        'hint' => 'Com logo, a logo aparece em tons neutros. Sem logo, aparece o nome. Deixe o nome vazio para esconder.',
                        'fields' => [
                            'name' => $f('text', 'Nome do escritório'),
                            'logo' => $f('image', 'Logo (opcional)'),
                        ],
                        'defaults' => [ // mockup: nomes fictícios
                            ['name' => 'Atelier Paralelo Arquitetura'],
                            ['name' => 'Studio Traço Arquitetos'],
                            ['name' => 'Casa Linha Interiores'],
                            ['name' => 'Oficina Nove Arquitetura'],
                        ],
                    ],
                    'depoimentos' => ['label' => 'Depoimentos', 'fields' => [
                        'testi_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Depoimentos'),
                        'testi_title'   => $f('text', 'Título', 'Quem já construiu com a Mafedo.'),
                    ]],
                    'depoimentos_itens' => ['label' => 'Depoimentos (itens)', 'repeat' => 6, 'prefix' => 'testi',
                        'hint' => 'Use depoimentos reais e identificados (nome e obra ou escritório), com autorização. Deixe o texto vazio para esconder.',
                        'fields' => [
                            'quote' => $f('textarea', 'Depoimento'),
                            'name'  => $f('text', 'Nome'),
                            'role'  => $f('text', 'Identificação', '', 'Ex.: Cliente | Apartamento | Jardins ou Arquiteta | Nome do escritório'),
                        ],
                        'defaults' => [ // mockup: depoimentos e nomes fictícios
                            ['quote' => 'Recebíamos fotos e um resumo da obra toda semana. Mesmo sem ir ao apartamento, sabíamos exatamente em que etapa estávamos e o que precisava ser decidido.',
                             'name' => 'Marina A.', 'role' => 'Cliente | Apartamento | Jardins'],
                            ['quote' => 'A equipe estudou o projeto antes de começar e trouxe as interferências para a mesa logo no início. O detalhamento da marcenaria foi executado exatamente como desenhamos.',
                             'name' => 'Rafael M.', 'role' => 'Arquiteto | Atelier Paralelo Arquitetura'],
                            ['quote' => 'A obra precisava terminar antes da mudança da equipe e terminou. O cronograma foi acompanhado de perto e as reuniões semanais deixaram tudo previsível.',
                             'name' => 'Carla T.', 'role' => 'Gerente administrativa | Escritório | Faria Lima'],
                        ],
                    ],
                ],
            ],

            // =================================================================
            'sobre' => [
                'label' => 'Sobre nós',
                'url' => '/sobre',
                'intro' => 'História, evolução, liderança e equipe técnica. O padrão Mafedo e missão, visão e valores ficam em Geral.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Sobre nós | Mafedo Engenharia'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Conheça a história, a liderança e a equipe técnica da Mafedo Engenharia, empresa de engenharia e execução de obras de alto padrão em São Paulo.'),
                    ]],
                    'intro' => ['label' => 'História', 'fields' => [
                        'intro_image'   => $f('image', 'Imagem', $img . 'corporativo-escritorio.jpg'),
                        'intro_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Sobre nós'),
                        'intro_title'   => $f('text', 'Título', 'Uma trajetória construída obra a obra.'),
                        'intro_text'    => $f('textarea', 'Texto', "A Mafedo Engenharia nasceu em São Paulo com o propósito de executar projetos de arquitetura com o mesmo cuidado com que foram desenhados.\n\nFundada por Fernando e Nathacia Brocchini, a empresa começou atendendo reformas residenciais e, obra após obra, ampliou sua atuação para escritórios corporativos e espaços comerciais, sempre com acompanhamento técnico próximo e gestão estruturada.\n\nHoje, a Mafedo reúne uma equipe técnica multidisciplinar e trabalha lado a lado com escritórios de arquitetura e design de interiores, do planejamento à entrega.", $mock . ' Deixe uma linha em branco para separar parágrafos.'),
                    ]],
                    'evolucao' => ['label' => 'Nossa evolução', 'fields' => [
                        'evo_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Nossa evolução'),
                        'evo_title'   => $f('text', 'Título', 'Como chegamos até aqui.'),
                    ]],
                    'evolucao_itens' => ['label' => 'Evolução (marcos)', 'repeat' => 6, 'prefix' => 'evo',
                        'hint' => $mock . ' Deixe o período vazio para esconder o marco.',
                        'fields' => [
                            'period' => $f('text', 'Período ou ano', '', 'Ex.: 2017'),
                            'title'  => $f('text', 'Título'),
                            'text'   => $f('textarea', 'Texto'),
                        ],
                        'defaults' => [
                            ['period' => '2017', 'title' => 'Fundação em São Paulo', 'text' => 'Início das atividades com reformas residenciais e acompanhamento técnico direto dos sócios em cada obra.'],
                            ['period' => '2020', 'title' => 'Obras corporativas e comerciais', 'text' => 'A atuação se amplia para escritórios e lojas, com processos de planejamento e suprimentos estruturados.'],
                            ['period' => '2023', 'title' => 'Parceria com arquitetos', 'text' => 'Consolidação das parcerias com escritórios de arquitetura e design de interiores de São Paulo.'],
                            ['period' => 'Hoje', 'title' => 'Três segmentos de atuação', 'text' => 'Obras residenciais, corporativas e comerciais, com equipe técnica multidisciplinar.'],
                        ],
                    ],
                    'fundadores' => ['label' => 'Liderança', 'fields' => [
                        'founders_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Liderança'),
                        'founders_title'   => $f('text', 'Título', 'Quem conduz a Mafedo.'),
                    ]],
                    'fundadores_itens' => ['label' => 'Fundadores e liderança (pessoas)', 'repeat' => 4, 'prefix' => 'founder',
                        'hint' => $mock . ' Foto vertical, de preferência com fundo neutro. Sem foto, aparecem as iniciais do nome. Deixe o nome vazio para esconder.',
                        'fields' => [
                            'name'  => $f('text', 'Nome'),
                            'role'  => $f('text', 'Cargo e formação'),
                            'photo' => $f('image', 'Foto'),
                            'text'  => $f('textarea', 'Apresentação curta'),
                        ],
                        'defaults' => [ // nomes reais dos sócios, cargos e textos de mockup
                            ['name' => 'Fernando', 'role' => 'Sócio-fundador | Engenharia e obras',
                             'text' => 'Responsável pela condução técnica das obras, do planejamento executivo à entrega. Acompanha de perto a compatibilização dos projetos e o padrão de execução de cada frente.'],
                            ['name' => 'Nathacia Brocchini', 'role' => 'Sócia-fundadora | Gestão e relacionamento',
                             'text' => 'Responsável pela gestão da empresa e pelo relacionamento com clientes e escritórios de arquitetura, garantindo comunicação clara em todas as etapas da obra.'],
                        ],
                    ],
                    'equipe' => ['label' => 'Equipe técnica', 'fields' => [
                        'team_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Equipe técnica'),
                        'team_title'   => $f('text', 'Título', 'Profissionais no escritório e em obra.'),
                        'team_text'    => $f('textarea', 'Texto', 'Engenheiros, arquitetos, encarregados e equipes de execução trabalham de forma integrada, com procedimentos de segurança e uso de EPIs nas frentes de obra.', $mock),
                    ]],
                    'equipe_fotos' => ['label' => 'Fotos da equipe', 'repeat' => 4, 'prefix' => 'teamphoto',
                        'hint' => 'As fotos atuais são ilustrativas (mockup). Troque por fotos reais: liderança, escritório e equipes em obra com EPIs. Deixe a legenda vazia para esconder.',
                        'fields' => [
                            'caption' => $f('text', 'Legenda'),
                            'image'   => $f('image', 'Foto'),
                        ],
                        'defaults' => [
                            ['caption' => 'Planejamento técnico', 'image' => '/assets/images/site/about-approach.jpg'],
                            ['caption' => 'Escritório', 'image' => $img . 'corporativo-escritorio.jpg'],
                            ['caption' => 'Equipe em obra, com EPIs', 'image' => '/assets/images/site/home-hero.jpg'],
                        ],
                    ],
                ],
            ],

            // =================================================================
            'metodo' => [
                'label' => 'Método Mafedo',
                'url' => '/metodo',
                'intro' => 'As seis etapas (título, texto e foto) ficam em Geral > Etapas do método.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Método Mafedo | Mafedo Engenharia'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Planejamento, gestão técnica, suprimentos, controle da qualidade, comunicação e pós-obra: conheça o método de trabalho da Mafedo Engenharia.'),
                    ]],
                    'topo' => ['label' => 'Topo da página', 'fields' => [
                        'head_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Método Mafedo'),
                        'head_title'   => $f('text', 'Título', 'Nosso método de trabalho.'),
                        'head_text'    => $f('textarea', 'Texto', 'Uma obra de alto padrão depende de decisões tomadas no momento certo. Nosso método organiza cada etapa, do estudo de viabilidade ao suporte depois da entrega.'),
                    ]],
                    'seguranca' => ['label' => 'Sua obra conduzida com segurança e transparência', 'fields' => [
                        'safe_image'   => $f('image', 'Imagem', $img . 'obra-em-execucao.jpg'),
                        'safe_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Experiência do cliente'),
                        'safe_title'   => $f('text', 'Título', 'Sua obra conduzida com segurança e transparência.'),
                        'safe_text'    => $f('textarea', 'Texto', 'O que você pode esperar da Mafedo durante a obra.', $mock),
                    ]],
                    'seguranca_itens' => ['label' => 'Segurança e transparência (itens)', 'repeat' => 8, 'prefix' => 'safe',
                        'hint' => $mock . ' Deixe o título vazio para esconder o item.',
                        'fields' => [
                            'title' => $f('text', 'Título'),
                            'text'  => $f('textarea', 'Texto'),
                        ],
                        'defaults' => [
                            ['title' => 'Acompanhamento da obra', 'text' => 'Relatórios periódicos com fotos, avanço físico e próximos passos.'],
                            ['title' => 'Custos e serviços adicionais', 'text' => 'Qualquer serviço fora do escopo é orçado e aprovado por escrito antes da execução.'],
                            ['title' => 'Comunicação com a arquitetura', 'text' => 'Dúvidas e ajustes de projeto são tratados diretamente com o escritório responsável.'],
                            ['title' => 'Controle de qualidade', 'text' => 'Inspeções por etapa, com registro e correção antes de avançar.'],
                            ['title' => 'Exigências do condomínio', 'text' => 'Documentação, horários, proteção de áreas comuns e regras internas cumpridas.'],
                            ['title' => 'Responsabilidade técnica', 'text' => 'Engenheiro responsável e ART conforme o escopo contratado.'],
                            ['title' => 'Entrega e pós-obra', 'text' => 'Vistoria final, lista de pendências, manual de uso e suporte conforme contrato.'],
                        ],
                    ],
                ],
            ],

            // =================================================================
            'servicos' => [
                'label' => 'Expertise (segmentos)',
                'url' => '/servicos',
                'intro' => 'A lista de segmentos em si é editada em Serviços, no menu lateral.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Expertise | Mafedo Engenharia'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Obras residenciais, corporativas e comerciais de alto padrão em São Paulo, com planejamento, acompanhamento técnico e controle de cronograma.'),
                    ]],
                    'topo' => ['label' => 'Topo da página', 'fields' => [
                        'head_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Nossa expertise'),
                        'head_title'   => $f('text', 'Título', 'Obras residenciais, corporativas e comerciais.'),
                        'head_text'    => $f('textarea', 'Texto', 'Intervenções de diferentes portes e níveis de complexidade, com planejamento, acompanhamento técnico e controle de cronograma.'),
                    ]],
                    'metodo' => ['label' => 'Chamada para o método', 'fields' => [
                        'method_title' => $f('text', 'Título', 'Conheça como conduzimos cada obra.'),
                        'method_btn'   => $f('text', 'Botão', 'Ver o Método Mafedo'),
                    ]],
                    'destaque' => ['label' => 'Bloco com imagem', 'fields' => [
                        'feature_image'   => $f('image', 'Imagem', $img . 'residencial-estar-01.jpg'),
                        'feature_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Rigor técnico na execução'),
                        'feature_title'   => $f('text', 'Título', 'Projetos de arquitetura executados com precisão.'),
                        'feature_text'    => $f('textarea', 'Texto', 'Compatibilização dos projetos, integração dos sistemas e atenção aos acabamentos em residências, escritórios e espaços comerciais.'),
                        'feature_btn'     => $f('text', 'Botão', 'Explore nosso portfólio'),
                    ]],
                ],
            ],

            // =================================================================
            'projetos' => [
                'label' => 'Portfólio',
                'url' => '/projetos',
                'intro' => 'As obras em si (fotos, ficha técnica, desafio) são editadas em Projetos, no menu lateral.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Portfólio | Mafedo Engenharia'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Obras residenciais, corporativas e comerciais de alto padrão executadas pela Mafedo Engenharia em São Paulo.'),
                    ]],
                    'topo' => ['label' => 'Página do portfólio', 'fields' => [
                        'head_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Obras realizadas'),
                        'head_title'   => $f('text', 'Título', 'Portfólio.'),
                        'head_text'    => $f('textarea', 'Texto', 'Obras residenciais, corporativas e comerciais executadas pela Mafedo, com o desafio técnico de cada uma.'),
                        'filter_all'   => $f('text', 'Filtro "Todas"', 'Todas'),
                        'empty_text'   => $f('text', 'Mensagem quando não há obras', 'Em breve, novas obras serão publicadas aqui.'),
                    ]],
                    'detalhe' => ['label' => 'Página de cada obra', 'fields' => [
                        'spec_title'        => $f('text', 'Título da ficha técnica', 'Ficha técnica'),
                        'label_name'        => $f('text', 'Rótulo "Nome da obra"', 'Nome da obra'),
                        'label_segment'     => $f('text', 'Rótulo "Segmento"', 'Segmento'),
                        'label_location'    => $f('text', 'Rótulo "Localização"', 'Localização'),
                        'label_area'        => $f('text', 'Rótulo "Área"', 'Área de intervenção'),
                        'label_scope'       => $f('text', 'Rótulo "Escopo"', 'Escopo'),
                        'label_duration'    => $f('text', 'Rótulo "Prazo"', 'Prazo de execução'),
                        'label_architect'   => $f('text', 'Rótulo "Arquitetura"', 'Arquitetura'),
                        'label_execution'   => $f('text', 'Rótulo "Execução"', 'Execução'),
                        'execution_value'   => $f('text', 'Valor de "Execução"', 'Mafedo Engenharia'),
                        'about_title'       => $f('text', 'Título do texto', 'Sobre a obra'),
                        'challenge_title'   => $f('text', 'Título do desafio', 'Desafio técnico'),
                        'execution_title'   => $f('text', 'Título das particularidades', 'Particularidades da execução'),
                        'contribution_title'=> $f('text', 'Título da contribuição', 'Contribuição da Mafedo'),
                        'features_title'    => $f('text', 'Título das características', 'Características'),
                        'gallery_eyebrow'   => $f('text', 'Texto pequeno da galeria', 'Detalhes'),
                        'gallery_title'     => $f('text', 'Título da galeria', 'Execução e acabamentos.'),
                        'cta_title'         => $f('text', 'Chamada de contato', 'Tem um projeto com desafios parecidos?'),
                        'cta_btn1'          => $f('text', 'Botão de contato', 'Converse sobre sua obra'),
                        'cta_btn2'          => $f('text', 'Botão outras obras', 'Explore nosso portfólio'),
                        'related_title'     => $f('text', 'Título das relacionadas', 'Outras obras'),
                    ]],
                    'servico' => ['label' => 'Página de cada segmento', 'fields' => [
                        'service_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Expertise'),
                        'service_btn'     => $f('text', 'Botão', 'Converse sobre sua obra'),
                        'service_others'  => $f('text', 'Título "outros"', 'Outros segmentos'),
                    ]],
                ],
            ],

            // =================================================================
            'contato' => [
                'label' => 'Contato',
                'url' => '/contato',
                'intro' => 'Telefone, e-mail, endereço e horário ficam em Configurações > Geral. WhatsApp e Instagram ficam em Configurações.',
                'sections' => [
                    'seo' => ['label' => 'Google e redes sociais (SEO)', 'fields' => [
                        'seo_title'       => $f('text', 'Título da aba / Google', 'Contato | Mafedo Engenharia'),
                        'seo_description' => $f('textarea', 'Descrição no Google', 'Converse com a Mafedo Engenharia sobre a sua obra residencial, corporativa ou comercial em São Paulo, pelo formulário ou WhatsApp.'),
                    ]],
                    'topo' => ['label' => 'Topo da página', 'fields' => [
                        'head_eyebrow' => $f('text', 'Texto pequeno acima do título', 'Contato'),
                        'head_title'   => $f('text', 'Título', 'Vamos conversar sobre sua obra?'),
                        'head_text'    => $f('textarea', 'Texto', 'Conte-nos um pouco sobre o seu projeto para que nossa equipe possa compreender suas necessidades.'),
                    ]],
                    'whatsapp' => ['label' => 'Atendimento direto pelo WhatsApp', 'fields' => [
                        'wa_title'      => $f('text', 'Título', 'Prefere falar agora?'),
                        'wa_text'       => $f('text', 'Texto', 'Fale direto com a nossa equipe pelo WhatsApp.'),
                        'btn_whatsapp'  => $f('text', 'Botão WhatsApp', 'Conversar no WhatsApp'),
                        'btn_instagram' => $f('text', 'Link Instagram', 'Instagram'),
                    ]],
                    'canais' => ['label' => 'Outros canais', 'fields' => [
                        'label_phone'    => $f('text', 'Rótulo do telefone', 'Telefone'),
                        'label_email'    => $f('text', 'Rótulo do e-mail', 'E-mail'),
                        'label_address'  => $f('text', 'Rótulo do endereço', 'Endereço'),
                        'label_hours'    => $f('text', 'Rótulo do horário', 'Atendimento'),
                    ]],
                    'formulario' => ['label' => 'Formulário', 'hint' => 'Obrigatórios: nome e WhatsApp. As opções de "Tipo de obra" e "Projeto de arquitetura" são fixas.', 'fields' => [
                        'form_title'        => $f('text', 'Título do formulário', 'Conte-nos sobre o seu projeto'),
                        'field_name'        => $f('text', 'Campo nome', 'Nome'),
                        'field_phone'       => $f('text', 'Campo WhatsApp', 'WhatsApp'),
                        'field_email'       => $f('text', 'Campo e-mail', 'E-mail'),
                        'field_type'        => $f('text', 'Campo tipo de obra', 'Tipo de obra'),
                        'field_location'    => $f('text', 'Campo localização e área', 'Localização e área aproximada'),
                        'field_location_ph' => $f('text', 'Exemplo dentro do campo localização', 'ex.: Jardins, São Paulo, 180 m²'),
                        'field_arch'        => $f('text', 'Campo projeto de arquitetura', 'Projeto de arquitetura'),
                        'field_message'     => $f('text', 'Campo mensagem', 'Mensagem'),
                        'field_message_ph'  => $f('text', 'Exemplo dentro do campo mensagem', 'Conte o que você pretende fazer e o prazo desejado.'),
                        'form_button'       => $f('text', 'Botão de envio', 'Iniciar atendimento'),
                        'form_note'         => $f('text', 'Observação abaixo do botão', 'Usamos seus dados apenas para retornar o contato.'),
                        'form_success'      => $f('text', 'Mensagem de sucesso', 'Recebemos suas informações. Nossa equipe entrará em contato em breve.'),
                    ]],
                ],
            ],

            // =================================================================
            'legal' => [
                'label' => 'Privacidade e Termos',
                'intro' => 'Formatação simples: linha começando com "## " vira título, linha começando com "- " vira item de lista, linha em branco separa parágrafos, **texto** fica em negrito e [texto](/contato) vira link. Use {empresa} para o nome da empresa.',
                'sections' => [
                    'privacidade' => ['label' => 'Política de Privacidade', 'fields' => [
                        'privacy_title' => $f('text', 'Título', 'Política de Privacidade'),
                        'privacy_body'  => $f('rich', 'Texto', "Esta Política de Privacidade descreve como a {empresa} coleta, utiliza e protege as informações fornecidas pelos usuários ao navegar neste site, nos termos da Lei Geral de Proteção de Dados (Lei nº 13.709/2018).\n\n## 1. Dados coletados\nColetamos os dados que você nos fornece voluntariamente no formulário de atendimento: nome, WhatsApp, e-mail, tipo de obra, localização e área aproximada, situação do projeto de arquitetura e mensagem. Também registramos o endereço IP e o navegador usados no envio, para segurança e prevenção de abuso.\n\n## 2. Finalidade do uso\n- Responder a solicitações e dar andamento ao atendimento solicitado;\n- Enviar informações sobre a obra ou o orçamento, quando solicitado;\n- Medir a audiência do site de forma agregada, apenas com o seu consentimento.\n\n## 3. Cookies e medição de audiência\nUtilizamos cookies essenciais para o funcionamento do site. Ferramentas de medição de audiência (como o Google Analytics) só são carregadas se você clicar em \"Aceitar\" no aviso de cookies. Para rever essa escolha, limpe os dados de navegação do site no seu navegador.\n\n## 4. Armazenamento e segurança\nAdotamos medidas técnicas e organizacionais para proteger os dados contra acesso não autorizado, perda ou alteração indevida. As mensagens ficam guardadas apenas pelo tempo necessário ao atendimento e às obrigações legais.\n\n## 5. Compartilhamento\nNão comercializamos dados pessoais. O compartilhamento ocorre apenas quando necessário para a prestação dos serviços ou por exigência legal.\n\n## 6. Direitos do titular\nVocê pode solicitar acesso, correção, exclusão ou portabilidade dos seus dados, bem como revogar consentimentos.\n\n## 7. Contato\nPara exercer seus direitos ou esclarecer dúvidas sobre esta política, entre em [contato](/contato) conosco.\n\n## 8. Atualizações\nEsta política pode ser atualizada periodicamente. Recomendamos a revisão regular desta página."),
                    ]],
                    'termos' => ['label' => 'Termos de Uso', 'fields' => [
                        'terms_title' => $f('text', 'Título', 'Termos de Uso'),
                        'terms_body'  => $f('rich', 'Texto', "Estes Termos de Uso regulam o acesso e a utilização do site da {empresa}. Ao navegar, você concorda com as condições abaixo.\n\n## 1. Uso do site\nO conteúdo deste site é disponibilizado para fins informativos. O uso deve respeitar a legislação vigente e os princípios de boa-fé.\n\n## 2. Propriedade intelectual\nTextos, imagens, marcas e demais elementos deste site pertencem à {empresa} ou a seus licenciadores e são protegidos por lei. É vedada a reprodução sem autorização.\n\n## 3. Conteúdo e disponibilidade\nEmpenhamo-nos para manter as informações atualizadas e o site disponível, mas não garantimos ausência de interrupções, erros ou imprecisões.\n\n## 4. Links de terceiros\nEste site pode conter links para sites externos. Não nos responsabilizamos pelo conteúdo ou pelas práticas de privacidade desses sites.\n\n## 5. Limitação de responsabilidade\nA {empresa} não se responsabiliza por danos decorrentes do uso ou da impossibilidade de uso deste site, salvo nas hipóteses previstas em lei.\n\n## 6. Alterações\nEstes termos podem ser modificados a qualquer momento. A versão vigente estará sempre disponível nesta página.\n\n## 7. Contato\nEm caso de dúvidas sobre estes termos, entre em [contato](/contato) conosco."),
                    ]],
                ],
            ],
        ];

        return $schema;
    }
}

if (!function_exists('content_section_fields')) {
    /**
     * Campos de uma seção já expandidos (seções 'repeat' viram prefix_1_campo...).
     * @return array<string,array> chave do campo => definição (com 'default' resolvido)
     */
    function content_section_fields(array $section): array
    {
        if (empty($section['repeat'])) {
            return $section['fields'];
        }
        $out = [];
        for ($i = 1; $i <= (int) $section['repeat']; $i++) {
            foreach ($section['fields'] as $name => $def) {
                $def['default'] = (string) ($section['defaults'][$i - 1][$name] ?? '');
                $def['item'] = $i;
                $out[$section['prefix'] . '_' . $i . '_' . $name] = $def;
            }
        }
        return $out;
    }
}

if (!function_exists('content_fields')) {
    /** Mapa plano "pagina.campo" => definição, para leitura rápida. */
    function content_fields(): array
    {
        static $flat = null;
        if ($flat !== null) {
            return $flat;
        }
        $flat = [];
        foreach (content_schema() as $page => $p) {
            foreach ($p['sections'] as $section) {
                foreach (content_section_fields($section) as $key => $def) {
                    $flat[$page . '.' . $key] = $def;
                }
            }
        }
        return $flat;
    }
}

if (!function_exists('c')) {
    /**
     * Texto/imagem editável. Ex.: c('home.hero_title').
     * Usa o valor salvo no painel ou, se não houver, o padrão do schema.
     */
    function c(string $key): string
    {
        $saved = Setting::get('content.' . $key);
        if ($saved !== null) {
            return (string) $saved;
        }
        return (string) (content_fields()[$key]['default'] ?? '');
    }
}

if (!function_exists('content_items')) {
    /**
     * Itens de uma seção repetível, ignorando os que têm o 1º campo vazio.
     * Ex.: content_items('geral', 'diferenciais_itens') => [['title'=>..,'icon'=>..], ...]
     */
    function content_items(string $page, string $sectionKey): array
    {
        $section = content_schema()[$page]['sections'][$sectionKey] ?? null;
        if ($section === null || empty($section['repeat'])) {
            return [];
        }
        $names = array_keys($section['fields']);
        $items = [];
        for ($i = 1; $i <= (int) $section['repeat']; $i++) {
            $item = [];
            foreach ($names as $name) {
                $item[$name] = c($page . '.' . $section['prefix'] . '_' . $i . '_' . $name);
            }
            if (trim($item[$names[0]]) !== '') {
                $items[] = $item;
            }
        }
        return $items;
    }
}

if (!function_exists('content_paragraphs')) {
    /** Converte texto com linhas em branco em parágrafos <p> (escapados). */
    function content_paragraphs(string $text, string $class = ''): string
    {
        $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
        $out = '';
        foreach (preg_split('/\R\s*\R/', trim($text)) ?: [] as $p) {
            if (trim($p) !== '') {
                $out .= '<p' . $cls . '>' . nl2br(e(trim($p))) . '</p>';
            }
        }
        return $out;
    }
}

if (!function_exists('content_lines')) {
    /** Uma linha por item, sem linhas vazias. */
    function content_lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $text) ?: []), static fn ($l) => $l !== ''));
    }
}

if (!function_exists('content_rich')) {
    /**
     * Formatação simples e segura para textos longos (privacidade/termos):
     * "## " título, "- " lista, linha em branco = parágrafo, **negrito**,
     * [texto](url) link (apenas http(s) ou caminho iniciado por "/").
     */
    function content_rich(string $text): string
    {
        $company = (string) Setting::get('company_name', 'Mafedo Engenharia');
        $inline = static function (string $s) use ($company): string {
            $s = e(str_replace('{empresa}', $company, $s));
            $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s) ?? $s;
            return preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', static function ($m) {
                $href = html_entity_decode($m[2], ENT_QUOTES);
                if (str_starts_with($href, '/')) {
                    $href = url($href);
                } elseif (!preg_match('#^https?://#i', $href)) {
                    return $m[1];
                }
                return '<a href="' . e($href) . '">' . $m[1] . '</a>';
            }, $s) ?? $s;
        };

        $html = '';
        foreach (preg_split('/\R\s*\R/', trim($text)) ?: [] as $block) {
            $lines = content_lines($block);
            $list = [];
            $para = [];
            $flushPara = static function () use (&$para, &$html): void {
                if ($para) { $html .= '<p>' . implode('<br>', $para) . '</p>'; $para = []; }
            };
            $flushList = static function () use (&$list, &$html): void {
                if ($list) { $html .= '<ul>' . implode('', array_map(static fn ($li) => '<li>' . $li . '</li>', $list)) . '</ul>'; $list = []; }
            };
            foreach ($lines as $line) {
                if (str_starts_with($line, '## ')) {
                    $flushPara(); $flushList();
                    $html .= '<h2>' . $inline(substr($line, 3)) . '</h2>';
                } elseif (str_starts_with($line, '- ')) {
                    $flushPara();
                    $list[] = $inline(substr($line, 2));
                } else {
                    $flushList();
                    $para[] = $inline($line);
                }
            }
            $flushPara(); $flushList();
        }
        return $html;
    }
}

if (!function_exists('webp_url')) {
    /**
     * URL da cópia WebP de uma imagem (mesmo nome, extensão .webp), se o
     * arquivo existir. Vale para /assets/... e para uploads. Senão, ''.
     */
    function webp_url(?string $path): string
    {
        if ($path === null || $path === '' || !preg_match('/\.(jpe?g|png)$/i', $path) || str_contains($path, '..')) {
            return '';
        }
        $webp = (string) preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return '';
        }
        $disk = str_starts_with($webp, '/')
            ? dirname(__DIR__, 2) . '/public' . $webp
            : rtrim((string) \App\Core\Config::get('uploads_path'), '/\\') . '/' . ltrim($webp, '/');
        return is_file($disk) ? upload_url($webp) : '';
    }
}

if (!function_exists('picture')) {
    /**
     * <picture> com WebP (quando existir) e o original como fallback.
     * $attrs é HTML de atributos extras para a <img> (já confiável, vindo das views).
     */
    function picture(?string $path, string $alt = '', string $attrs = 'loading="lazy" decoding="async"'): string
    {
        $src = upload_url($path);
        $webp = webp_url($path);
        $img = '<img src="' . e($src) . '" alt="' . e($alt) . '" ' . $attrs . '>';
        return $webp !== ''
            ? '<picture><source srcset="' . e($webp) . '" type="image/webp">' . $img . '</picture>'
            : $img;
    }
}

if (!function_exists('media_or_placeholder')) {
    /**
     * Foto (picture) ou, se a imagem for removida no painel, um bloco neutro
     * com o símbolo da marca (sem textos do tipo "a enviar").
     */
    function media_or_placeholder(?string $path, string $alt, string $placeholderLabel = ''): string
    {
        if ($path !== null && trim($path) !== '') {
            return picture($path, $alt);
        }
        return '<div class="ph" role="img" aria-label="' . e($alt) . '"><img class="ph__mark" src="' . e(asset('images/brand/icon-192.png')) . '" alt="" loading="lazy"></div>';
    }
}

if (!function_exists('person_photo')) {
    /** Foto de uma pessoa ou, sem foto, um retrato tipográfico com as iniciais. */
    function person_photo(?string $path, string $name): string
    {
        if ($path !== null && trim($path) !== '') {
            return picture($path, $name);
        }
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . (count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : ''));
        return '<div class="monogram" role="img" aria-label="' . e($name) . '"><span>' . e($initials) . '</span></div>';
    }
}

if (!function_exists('content_icon_options')) {
    /** Ícones disponíveis no seletor do painel. */
    function content_icon_options(): array
    {
        return [
            'people'        => 'Equipe',
            'gerenciamento' => 'Prancheta / gestão',
            'clock'         => 'Relógio / prazo',
            'logistica'     => 'Caminhão / logística',
            'expertise'     => 'Medalha / expertise',
            'shield'        => 'Escudo / confiança',
            'gear'          => 'Engrenagem',
            'residencial'   => 'Casa',
            'corporativo'   => 'Prédio / escritório',
            'comercial'     => 'Loja',
            'construcao'    => 'Construção',
            'reforma'       => 'Reforma',
            'projeto'       => 'Projeto / compasso',
            'check'         => 'Check',
        ];
    }
}
