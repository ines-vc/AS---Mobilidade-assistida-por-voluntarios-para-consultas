# ADR-007: Proteção de dados pessoais e de saúde

- **Estado:** Proposto (2026-11-18)
- **Requisitos relacionados:** RNF-05; restrição 4.3 (RGPD, alojamento na UE)

## Contexto
O sistema guarda dados de identificação e de saúde/mobilidade de pessoas idosas. O RNF-05 exige encriptação em trânsito e em repouso e controlo de acessos por perfil de ator.

## Decisão
- **Em trânsito:** HTTPS com TLS 1.3 em toda a aplicação e na API; HSTS ativo.
- **Em repouso:** os campos sensíveis (condicionantes médicas, contactos, morada) usam os *casts* `encrypted` do Laravel (AES-256), com a chave fora do repositório. BD e *backups* em região UE.
- **Acessos:** autorização por perfil com *Policies* do Laravel (ex.: um técnico só vê os utentes da sua IPSS; um voluntário só vê os dados das suas missões).
- **B2B:** o hospital envia só o nº da consulta e o tipo de evento, nunca dados clínicos.

## Alternativas consideradas
- **Apenas encriptação de disco da BD:** não protege contra acessos indevidos na aplicação nem contra fugas por *dumps*.

## Consequências
- (+) Cumpre o RNF-05 e reduz o impacto de uma fuga de dados.
- (−) Os campos cifrados não são pesquisáveis nem ordenáveis em SQL; as pesquisas fazem-se por campos não sensíveis (ID, nº de consulta).
