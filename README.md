# xq-app-crm

新齐客户关系管理模块（`xqkeji/xq-app-crm`），基于[新齐低代码开发框架（php-xqkeji）](https://github.com/xqkeji/php-xqkeji)与 [xq-app-admin](https://github.com/xqkeji/xq-app-admin) 后台管理系统。以「客户」为中心，提供客户类别、客户来源、客户信息、信用等级、客户信用、客户订单、客户跟踪七大管理功能。

本包为 Composer `library`，**不能独立运行**，需安装到 [fast-admin](https://github.com/xqkeji/fast-admin) 等宿主项目中；安装后会自动在后台左侧生成「客户关系管理」菜单分组。

## 功能特性

| 菜单 | 路由 | 功能说明 |
| --- | --- | --- |
| 客户类别管理 | `customer_type/admin` | 客户类别字典：新增、编辑、删除、批量删除、启停、排序、下拉选项 |
| 客户来源管理 | `customer_source/admin` | 客户来源字典，操作同上 |
| 客户信息管理 | `customer/admin` | 客户档案：新增、编辑、删除、批量删除、启停、**导出**、按姓名/号码搜索 |
| 信用等级管理 | `credit_level/admin` | 信用等级字典，操作同类别管理 |
| 客户信用管理 | `credit/admin` | 客户信用记录，关联客户与信用等级 |
| 客户订单管理 | `order/admin` | 客户订单：产品、总价、订单状态、送货地址、支付方式 |
| 客户跟踪管理 | `track/admin` | 跟进记录：交流日期、交流内容、成效 |

各模块均提供标准的列表、新增、编辑、删除、状态切换（`change`）、批量删除（`b_delete`）操作，并通过 `config/acl.php` 做细粒度权限控制；客户、类别、来源、等级提供 `getoption` 接口供下拉框实时取数。

## 关于新齐低代码开发框架

本包底层依赖 [php-xqkeji](https://github.com/xqkeji/php-xqkeji) —— 新齐低代码开发框架的 PHP C 扩展。该仓库以二进制形式分发 Windows（`php_xqkeji.dll`）与 Linux（`xqkeji.so`）两种扩展文件，安装后由 PHP 加载，为上层应用提供一整套低代码基础设施。从本包及 admin / base 模块的实际使用来看，框架主要包含：

| 命名空间 | 用途 |
| --- | --- |
| `xqkeji\App` / `xqkeji\Event` | 应用入口与事件机制 |
| `xqkeji\mvc`（`\builder\Model`、`\model\Config`、`\action\*`） | MVC 架构、动态模型与通用动作（列表 / 增删改 / 批量删除等） |
| `xqkeji\form` + `xqkeji\form\element\*` | 低代码表单 / 表格引擎及丰富的表单元素（文本、下拉、单选、日期、文件上传等） |
| `xqkeji\helper\Menu` | 后台菜单构建 |
| `xqkeji\image`（`\Enum`、`\adapter\Gd`） | 图像处理 |
| `xqkeji\captcha\click\*` | 滑动 / 点选验证码校验 |

本包正是在这些能力之上，以「配置式定义」实现业务：表单（`src/form/`）、表格（`src/table/`）、菜单与权限（`src/config/`）大多只做声明，运行期由框架渲染与调度。

> 框架本体为闭源软件，扩展二进制与授权条款见 [php-xqkeji 仓库](https://github.com/xqkeji/php-xqkeji)，不在本包 AGPL-3.0 授权范围内。

## 运行环境

本包运行在宿主项目（fast-admin）中，运行环境与宿主一致，依赖新齐低代码开发框架的 PHP 扩展与 MongoDB（CRM 数据全部存储在 MongoDB，由框架模型层访问）。可按需三选一：

| 方式 | 适用平台 | 说明 | 仓库 |
| --- | --- | --- | --- |
| **wnmmp** | Windows | nginx + MySQL + MongoDB + PHP 绿色集成包，免安装、解压即用 | [xqkeji/wnmmp](https://github.com/xqkeji/wnmmp) |
| **dnmmp** | Linux（也支持 WSL2、macOS、Windows + Docker Desktop） | Docker 集成环境，一条脚本自动安装 Docker 并启动 nginx、mysql、mongodb、xqkeji(PHP) 容器 | [xqkeji/dnmmp](https://github.com/xqkeji/dnmmp) |
| **php-xqkeji** | 任意系统 | 已有 PHP + MongoDB 环境时，只自行安装框架的 PHP 扩展（提供 .so 与 .dll） | [xqkeji/php-xqkeji](https://github.com/xqkeji/php-xqkeji) |

> `php-xqkeji` 为闭源程序，采用双重授权，条款见其仓库 README。

## 安装

先按宿主仓库的说明创建 fast-admin 项目，再在项目目录安装本模块：

```bash
cd <fast-admin 项目目录>
composer require xqkeji/xq-app-crm
```

依赖：

- `xqkeji/xq-app-admin:^1.0` —— 后台管理框架，本包的菜单与权限依附于它
- `xqkeji/xq-res-bootstrap-select:^1.0` —— 客户搜索下拉框（SelectPicker）所需前端资源

安装过程会通过 `post-package-install` 脚本自动调用 `xqkeji\app\crm\composer\Install::postInstall` 初始化基础数据（见下节）。

### 本地开发 / 未发布版本接入

如需接入尚未发布到 Packagist 的本地源码（例如开发调试），可在宿主 `composer.json` 中用 `path` 仓库 + 软链接方式引入：

```json
{
    "require": {
        "xqkeji/xq-app-crm": "dev-main as 1.2.x-dev"
    },
    "repositories": [
        {
            "type": "path",
            "url": "F:/docker/code/php/xq-app-crm",
            "options": { "symlink": true }
        }
    ]
}
```

> 注意：`symlink: true` 下宿主的安装/资源脚本可能写回本地源码目录；如需严格隔离源包，请把 `symlink` 设为 `false`（复制模式）。

## 安装时自动初始化的数据

`postInstall` 从宿主 `config/container.php` 的 `db` 配置读取 MongoDB 连接信息（hostname / hostport / database / username / password）并连接。初始化是**幂等**的：对应集合已有数据时跳过，不会覆盖用户数据。

- `crm_customer_type`（客户类别）：普通客户、银牌客户、金牌客户（ordernum 1/2/3）
- `crm_credit_level`（信用等级）：一般、良好、优秀（ordernum 1/2/3）

初始化记录统一包含 `name`、`desc`、`status=1`、`ordernum`、`create_time`、`update_time` 字段。若宿主缺少 `config/container.php` 或其 `db` 配置，安装会抛出异常终止。

## 集成配置

模块被宿主识别需要三处注册，通常由 composer 安装脚本自动完成，手动集成时请核对：

1. **模块注册** —— 宿主 `config/composer.php`：
   ```php
   'crm' => 'xqkeji/xq-app-crm',
   ```
2. **命名空间自动加载** —— 宿主 `config/loader.php`：
   ```php
   'xqkeji\\app\\crm\\' => [ 'xqkeji/xq-app-crm/src/' ],
   ```
3. **权限与菜单** —— 本包 `src/config/acl.php` 在 `admin/auth` 下声明 7 个控制器的动作白名单，`src/config/menu.php` 声明左侧菜单。安装后需在后台「角色管理」中为相应角色勾选授权，菜单与操作才可见可用。

说明：

- 后台首页路由由 admin 模块的 `admin\user@index` 提供；本包不改动默认路由，只新增「客户关系管理」菜单分组。
- 中文文案集中在 `src/lang/zh_cn.php`，可按项目需要补充或覆盖。
- `src/controller/Auth.php` 提供 `guest` 可访问的 `token` 动作，用于前端 AJAX 的 CSRF token。

## 数据模型与字段

各实体由框架动态模型映射到 MongoDB 集合（集合名以 `crm_` 为前缀），无需在 `model/` 目录编写模型类。

| 实体 | 主要字段 |
| --- | --- |
| `customer` 客户 | name（姓名）、sex（性别）、source_id（来源）、type_id（类别）、phone、email、position（职位）、company_name、company_address、country、desc、ordernum、status |
| `customer_type` / `customer_source` / `credit_level` 字典 | name、desc、ordernum、status |
| `credit` 客户信用 | customer_id、credit_id（信用等级）、level（一级～九级）、desc、status |
| `order` 客户订单 | customer_id、name（产品）、price（总价）、order_status（已出/未出）、address（送货地址）、phone、paytype（现金/银行转账/微信/支付宝）、desc、status |
| `track` 客户跟踪 | customer_id、date（交流日期）、content（交流内容）、result（成效） |

约定：

- 字典项 status=1 才会出现在表单下拉框中，下拉项按 `ordernum` 排序。
- 列表页通过 `form/element` 的下拉组件实时取字典数据，通过 `table/element` 的 `format()` 把关联 ID 显示为名称（客户名、类别名、来源名、等级名等）。
- 客户信息列表支持按「姓名或联系号码」模糊搜索（`xq-s-name|phone,like`），并可通过 `xq-export` 按钮导出。

## 项目结构

```
src/
├── composer/Install.php       composer 安装后初始化基础字典数据
├── config/
│   ├── acl.php                权限白名单（admin/auth 下 7 个控制器）
│   ├── menu.php               后台左侧菜单（客户关系管理分组）
│   ├── router.php             路由（默认路由指向 admin 首页）
│   ├── container.php          容器配置（当前为空）
│   ├── event.php              事件配置（当前为空）
│   └── param.php              系统参数（当前为空）
├── controller/Auth.php        token 动作（前端 CSRF）
├── form/                      新增/编辑/搜索表单定义
│   └── element/               复用表单元素（客户/类别/来源/信用下拉、支付方式、性别等）
├── table/                     列表页表格定义
│   └── element/               列表单元格元素（关联 ID 转名称、值格式化）
├── lang/zh_cn.php             中文语言包
├── event/ model/ view/        预留扩展目录
```

## 发布与 CHANGELOG

- 发布走 `bin/release.sh`（开发工具，不参与包运行）：按提交记录生成 `CHANGELOG.md` 的版本段落 -> 提交 -> 打标签 -> 推送。不带参数即在最近标签上 patch +1（沿用它的 v 前缀写法）；`--dry-run` 只打印段落，`--regen` 按全部历史标签重建整份文件。
- git 没有 pre-tag 钩子，能在建标签前中止的只有 reference-transaction（git>=2.34）。`.githooks/reference-transaction` 用的就是它：手工 `git tag <版本号>` 时，被标提交的 `CHANGELOG.md` 里找不到对应的 `## <版本号>` 段落就拒绝建标签，并提示改跑 `bin/release.sh <版本号>`。脚本首次运行会自动 `git config core.hooksPath .githooks`。
- 提交标题的头一句就是 changelog 正文，写成「主题：做了什么；为什么」，`feat`/`fix`/`docs` 这类前缀会自动分组。

## 许可协议（双重授权）

本项目采用**双重授权**模式，您可任选其一：

1. **开源免费授权**：将本项目（含您基于本项目开发的用户代码）以
   [AGPL-3.0-only](https://www.gnu.org/licenses/agpl-3.0.html) 条款公开发布，
   即通过网络提供服务时也向用户提供相应源码，即可**免费使用**，无需购买商业授权。
2. **商业授权**：若您的代码**未**以 [OSI 认证的开源许可证](https://opensource.org/licenses) 开源
   （例如闭源商业软件、SaaS/云服务、嵌入式产品、内部工具等任意场景），
   则必须事先与授权方签署《商业许可协议》并支付费用后方可使用。

> 开源授权的完整条款以仓库根目录的 [LICENSE](./LICENSE)（AGPL-3.0 全文）为准；
> 商业授权的范围、期限与费用以双方签署的《商业许可协议》为准。

## 如何获取商业授权

如需商业授权，请联系开发者（xqkeji）洽询授权范围、期限与费用。官网：https://xqkeji.cn/

> **提示：** 本项目运行所依赖的 `php-xqkeji`（新齐低代码开发框架的 PHP 扩展）为**闭源程序**，
> 不在本项目 AGPL-3.0 授权范围内，使用它须遵循该扩展自身的许可条款（同样采用双重授权，详见其仓库 README）。
