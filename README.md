## Boilerplate for Contao Bundle (Contao 5.7)

1. Create a contao project with the manager
2. Copy all folder into the root dir
3. Clear cache and install the included bundle
4. Clear cache and update database
5. Create a new BackendUSER!


![Screenshot 2024-11-01 082913-cte](https://github.com/user-attachments/assets/899e75e4-b9cf-44ab-9720-c25af2bd03f9)


![Screenshot 2024-11-01 082842-list](https://github.com/user-attachments/assets/815cbbc1-6bdc-4c05-93d2-92bbd8ab6c04)


**Following tables not included:**   
vendor/bin/contao-console contao:backup:create -i +tl_log,+tl_undo,+tl_message_queue,+tl_version,+tl_user,+altcha_challenges,+rememberme_token,+tl_crawl_queue,+tl_cron_job,+webauthn_credentials