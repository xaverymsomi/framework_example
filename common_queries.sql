create table mx_attachment
(
    id                          int identity
        primary key,
    txt_row_value               varchar(50) default newid(),
    opt_mx_entity_type_id       int,
    entity_id                   varchar(10),
    txt_attachment_name         nvarchar(max),
    txt_file_name               nvarchar(max),
    opt_mx_attachment_type_id   int,
    int_is_reuploaded           int,
    opt_mx_attachment_status_id int,
    txt_action                  nvarchar(max),
    tar_comment                 nvarchar(max),
    txt_performed_by            varchar(20),
    dat_performed_date          date,
    int_added_by                int,
    dat_added_date              datetime
)

create table mx_attachment_status
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(30),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_attachment_type
(
    id            int identity
        primary key,
    txt_row_value varchar(50) default newid(),
    txt_name      nvarchar(max)
)

create table mx_entity_type
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_invoice
(
    id                       int identity
        primary key,
    txt_row_value            varchar(50) default newid(),
    opt_mx_application_id    int,
    txt_invoice_number       varchar(50),
    int_parent_id            int,
    txt_control_number       varchar(50),
    dbl_amount               float,
    dbl_amount_due           float,
    opt_mx_currency_id       int,
    dat_expiry_date          date,
    opt_mx_invoice_type_id   int,
    opt_mx_invoice_status_id int,
    int_added_by             int,
    dat_added_date           datetime
)

create table mx_invoice_status
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_invoice_type
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         nvarchar(max),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_notification
(
    id                          int identity
        primary key,
    txt_row_value               varchar(50) default newid(),
    opt_mx_notification_type_id int,
    opt_mx_login_credential_id  int,
    tar_message                 nvarchar(max) not null,
    int_is_opened               int,
    dat_opened_date             date,
    dat_from_date               date,
    dat_to_date                 date,
    opt_mx_state_id             int,
    int_added_by                int,
    dat_added_date              datetime,
    txt_title                   varchar(150)
)

create table mx_notification_category
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_notification_type
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_payment
(
    id                               int identity
        primary key,
    txt_row_value                    varchar(50) default newid(),
    opt_mx_invoice_id                int,
    txt_transaction_number           varchar(20),
    dat_paid_date                    date,
    dbl_amount                       float,
    opt_mx_currency_id               int,
    opt_mx_payment_provider_id       int,
    txt_mobile_number                varchar(20),
    txt_payment_reference_number     varchar(20),
    opt_mx_payment_status_id         int,
    txt_remarks                      nvarchar(max),
    txt_third_party_reference_number varchar(20),
    int_added_by                     int,
    dat_added_date                   datetime
)

create table mx_payment_mode
(
    id                         int identity
        primary key,
    txt_row_value              varchar(50) default newid(),
    txt_name                   varchar(20),
    opt_mx_payment_provider_id int,
    txt_color                  varchar(30),
    txt_portal_color           varchar(30)
)

create table mx_payment_provider
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_payment_status
(
    id               int identity
        primary key,
    txt_row_value    varchar(50) default newid(),
    txt_name         varchar(20),
    txt_color        varchar(30),
    txt_portal_color varchar(30)
)

create table mx_receipt
(
    id                 int identity
        primary key,
    txt_row_value      varchar(50) default newid(),
    txt_receipt_number varchar(20),
    opt_mx_payment_id  int,
    dbl_amount         float,
    opt_mx_currency_id int,
    dat_paid_date      date,
    tim_paid_time      time,
    int_added_by       int,
    dat_added_date     datetime
)

