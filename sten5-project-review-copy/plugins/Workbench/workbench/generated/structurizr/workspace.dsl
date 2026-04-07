workspace "Lexicon Application" "CakePHP5 app for lexicon/attributes editing with plugin architecture." {
  model {
    lexicon = softwareSystem "Lexicon Application" "CakePHP5 app for lexicon/attributes editing with plugin architecture."
    admin = person "Administrator" "System administrator managing lexicon data"
    developer = person "Developer" "API developer accessing lexicon services"
    linguist = person "Linguist" "Domain expert managing linguistic data"
    auth_sso = softwareSystem "SSO Provider" "External single sign-on service"
    softwareSystem lexicon {
      ui_admin = container "Admin Web Interface" "CakePHP admin templates and views"
      ui_api_docs = container "API Documentation" "OpenAPI/Swagger documentation"
      ctrl_core = container "Core Controllers" "Main application controllers (Pages, Errors, etc.)"
      ctrl_attributes = container "Attribute Controllers" "HTTP endpoints for attribute management"
      ctrl_lexicon = container "Lexicon Controllers" "Lexicon entry management endpoints"
      svc_attributes = container "Attribute Service" "Business logic for attribute operations"
      svc_lexicon = container "Lexicon Service" "Lexicon management business logic"
      plugin_lemoninterop = container "Lemon Interop Plugin" "Lemon model interoperability services"
      plugin_lemontools = container "Lemon Tools Plugin" "Lemon schema and compliance tools"
      plugin_langdict = container "Language Dictionary Plugin" "Multi-language dictionary support"
      plugin_usermgmt = container "User Management Plugin" "User authentication and authorization"
      plugin_workbench = container "Workbench Plugin" "Testing and development utilities"
      model_attributes = container "Attribute Models" "Entity and Table classes for attributes"
      model_lexicon = container "Lexicon Models" "Entity and Table classes for lexicon"
      db_mysql = container "MySQL Database" "Primary relational data store"
      cache_redis = container "Redis Cache" "Application caching layer"
      queue_jobs = container "Job Queue" "Background job processing"
      logger = container "Logging System" "Structured logging"
    }
    admin -> ui_admin "manages data via"
    developer -> ui_api_docs "consults"
    linguist -> ui_admin "edits data via"
    ui_admin -> ctrl_core "HTTP requests"
    ui_admin -> ctrl_attributes "manages attributes"
    ui_admin -> ctrl_lexicon "manages lexicon"
    ctrl_attributes -> svc_attributes "delegates to"
    ctrl_lexicon -> svc_lexicon "delegates to"
    ctrl_core -> plugin_usermgmt "authenticates via"
    svc_attributes -> plugin_lemoninterop "uses"
    svc_lexicon -> plugin_lemontools "validates via"
    svc_lexicon -> plugin_langdict "translates via"
    plugin_lemoninterop -> model_attributes "queries"
    plugin_lemontools -> model_lexicon "analyzes"
    plugin_usermgmt -> db_mysql "stores users"
    model_attributes -> db_mysql "persists"
    model_lexicon -> db_mysql "persists"
    svc_attributes -> cache_redis "caches in"
    ctrl_attributes -> queue_jobs "queues jobs in"
    plugin_workbench -> logger "logs via"
    plugin_usermgmt -> auth_sso "authenticates with"
  }
  views {
    systemContext lexicon "SystemContext" {
      include *
      autoLayout lr
    }
    container lexicon "Containers" {
      include *
      autoLayout lr
    }
    theme default
  }
}
