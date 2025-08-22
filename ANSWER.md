

# ANSWER.md

Durante a refatoração deste projeto, meu foco foi deixar o sistema seguro, escalável e fácil de manter — pensando sempre em quem vai dar manutenção ou evoluir o backend depois de mim.

### 1. Estrutura mais limpa e desacoplada
O CRUD de usuários foi refeito para seguir SOLID e Clean Code. Separei tudo em camadas: Controller, Service, Repository, Request e Resource. Cada parte tem seu papel, o que deixa o código mais fácil de testar, entender e evoluir.

### 2. Segurança e autenticação
Implementei o Laravel Passport para garantir autenticação OAuth2 de verdade. Configurei o guard `api` para usar Passport e protegi todas as rotas do CRUD com o middleware `auth:api`. No AuthServiceProvider, incluí `$this->registerPolicies();` para garantir que as políticas de autorização estejam sempre registradas, como manda o figurino do Passport.

### 3. Respostas RESTful e padronizadas
O middleware `Authenticate` foi ajustado para nunca redirecionar em APIs, sempre retornando erro JSON. O Handler de exceções agora garante que requisições não autenticadas recebam resposta 401 JSON, e ainda pode redirecionar para a documentação da API se o acesso for via navegador.

### 4. Testes automatizados
Os testes de Feature simulam autenticação via Passport usando `$this->actingAs($user, 'api')`. Criei o helper `actingAsUser()` para evitar repetição e deixar os testes mais legíveis. Para garantir segurança, adicionei testes que validam o retorno 401 em todos os endpoints do CRUD quando não autenticado, além de cenários de erro 404 e 422. Os testes unitários focam só na lógica dos Services, sem autenticação.

### 5. Commits
Cada alteração foi registrada em um commit específico, seguindo convenção semântica (`feat`, `fix`, `refactor`, `chore`). Isso facilita entender o histórico do projeto e avaliar cada etapa do trabalho.

### 6. Documentação
O Swagger foi ajustado para refletir autenticação OAuth2 via Passport, usando scheme bearer, e o uso dos endpoints. As instruções e exemplos foram atualizados para garantir que qualquer dev consiga consumir a API e autenticar sem dor de cabeça.

### 7. Correção no run build
O Makefile foi ajustado para garantir que o banco esteja pronto antes de rodar migrations e seeds, evitando erros chatos de ambiente. Também criei um Seeder para facilitar testes de autenticação e acelerar o onboarding de novos devs.

---

**Resumo:**
O projeto agora está mais seguro, limpo e fácil de evoluir. Todas as decisões que tomei priorizam escalabilidade, manutenção e experiência do desenvolvedor. Cada commit conta uma parte dessa história e pode ser revisado para entender o racional por trás de cada ajuste.