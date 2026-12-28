<p align="center">
  <a href="https://ag.tavardt.com">
    <img src="https://ag.tavardt.com/assets/img/tavardt-banner.png" alt="TAVARDT" width="1024" />
  </a>
</p>


# Magento 2 Enterprise Hardening

<div align="center">
  <p>Elite B2B Security & Scaling Configurations for Adobe Commerce / Magento 2.</p>
  <p>
    <a href="#english">🇺🇸 English</a> | 
    <a href="#português">🇧🇷 Português</a>
  </p>
</div>

---

<a id="english"></a>
## 🇺🇸 English

### High-Performance E-commerce Infrastructure
This repository contains the official **TAVARDT Agency** hardening templates for corporate Magento 2 (Adobe Commerce) environments. Magento is an incredibly powerful but resource-heavy platform; these configurations ensure the platform scales during peak traffic events (like Black Friday) while keeping sensitive financial and customer data strictly secure.

### Contents
- **`nginx-secure.conf`**: Nginx server rules to isolate application paths (`/app`, `/var`, `/vendor`), block dot-files, and restrict PHP execution strictly to the main frontend controller, preventing malicious script uploads from executing.
- **`env-secure.php`**: Snippets for the sensitive `env.php` file, focusing on integrating **Redis** for sessions and full-page caching. This prevents the database from locking up during checkout spikes.
- **`zero-downtime-deploy.sh`**: A shell script to execute Magento's heavy compilation tasks (`di:compile` and `static-content:deploy`) safely, ensuring correct file ownership (`www-data`) and preventing site crashes during production updates.

### Implementation Guide
1. The `nginx-secure.conf` contents should be merged into your Nginx server block configuration. Do not replace your entire file blindly.
2. The `env-secure.php` arrays must be merged carefully into `app/etc/env.php`. Ensure you have an active Redis server running on port `6379`.

### Contact & Services
Looking for elite B2B infrastructure and high-ticket digital engineering?
- **Website:** [ag.tavardt.com](https://ag.tavardt.com/)
- **Email:** contact@tavardt.com

---

<a id="português"></a>
## 🇧🇷 Português

### Infraestrutura de Alta Performance para E-commerce
Este repositório contém os templates oficiais de "Hardening" (blindagem) da **TAVARDT** para ambientes corporativos Magento 2 (Adobe Commerce). O Magento é uma plataforma incrivelmente poderosa, mas que consome muitos recursos; estas configurações garantem que a loja escale durante eventos de pico de tráfego (como a Black Friday), mantendo os dados financeiros rigorosamente seguros.

### Conteúdo
- **`nginx-secure.conf`**: Regras de servidor Nginx para isolar caminhos da aplicação (`/app`, `/var`, `/vendor`), bloquear arquivos ocultos e restringir a execução de PHP estritamente ao controlador principal, impedindo a execução de uploads maliciosos.
- **`env-secure.php`**: Trechos para o arquivo sensível `env.php`, com foco na integração do **Redis** para gerenciamento de sessões e cache de página inteira (FPC). Isso evita que o banco de dados trave durante surtos de vendas no checkout.
- **`zero-downtime-deploy.sh`**: Um script Bash para executar as pesadas tarefas de compilação do Magento (`di:compile` e `static-content:deploy`) com segurança, garantindo a propriedade correta dos arquivos (`www-data`) e prevenindo quedas do site durante atualizações em produção.

### Guia de Implementação
1. O conteúdo do `nginx-secure.conf` deve ser mesclado no bloco de configuração do seu Nginx. Não substitua seu arquivo inteiro cegamente.
2. Os arrays do `env-secure.php` devem ser inseridos com cuidado no arquivo `app/etc/env.php`. Certifique-se de ter um servidor Redis ativo rodando na porta `6379`.

### Contato & Serviços
Procurando por infraestrutura B2B de elite e engenharia digital high-ticket?
- **Site:** [ag.tavardt.com/br/](https://ag.tavardt.com/br/)
- **E-mail:** contato@tavardt.com
