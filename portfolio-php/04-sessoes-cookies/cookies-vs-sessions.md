# $_COOKIE vs $_SESSION

| Característica  | Sessão                                | Cookie                              |
|------------------|-----------------------------------------|--------------------------------------|
| Armazenamento    | No servidor                             | No navegador do usuário              |
| Duração          | Até o navegador ser fechado             | Definida pelo tempo do cookie        |
| Tamanho          | Limitado apenas pela memória do servidor| ~4KB por cookie                      |
| Segurança        | Mais segura                             | Menos segura (acessível ao client)   |
| Visibilidade     | Invisível ao usuário                    | Pode ser visualizado/editado         |

**Resumo:** Sessões são melhores para dados sensíveis e temporários.
Cookies são melhores para dados que precisam ser mantidos entre visitas
e não são confidenciais.
