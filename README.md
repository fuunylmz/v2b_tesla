# Magpie - Tesla Style Theme for Xboard

Magpie 是一个为 [Xboard](https://github.com/cedar2025/Xboard) 面板设计的 Tesla 风格主题。它采用了极简、科技感十足的设计语言，模仿 Tesla 官网的视觉体验，为用户提供高端、流畅的使用感受。

## ✨ 特性

- **Tesla 设计语言**: 使用 Montserrat 和 Orbitron 字体，配合 Tesla 标志性的红、蓝、黑配色，打造沉浸式体验。
- **自定义登录/注册页**: 内置 "Tesla Disguise" 伪装登录界面，完美复刻 Tesla 账户登录页，支持邮箱登录、注册及验证码发送。
- **响应式设计**: 完美适配桌面端和移动端，无论在电脑还是手机上都能获得最佳浏览体验。
- **高度可配置**: 支持自定义主题色（默认、黑色等）和背景图片。
- **深度集成**: 针对 Naive UI 组件进行了深度定制，覆盖侧边栏、卡片、按钮、表格等核心组件，确保风格统一。

## 🛠️ 安装说明

1. **下载主题**: 将本项目代码下载或克隆到本地。
2. **部署**: 将 `v2b_tesla` 文件夹（或重命名为你喜欢的名字）放置在 Xboard 项目的 `public/theme/` 目录下。
3. **配置**:
   - 确保 `config.json` 文件存在且配置正确。
   - 如果是开发环境，请参考 `env.example.js` 创建 `env.js` 并配置 API 地址。

## ⚙️ 配置选项

### 主题配置 (`config.json`)

在 Xboard 后台的主题设置中，你可以配置以下选项：

- **主题色 (`theme_color`)**: 选择主题的主色调，支持 `default` (默认) 和 `black` (黑色)。
- **背景图片 URL (`background_url`)**: 自定义登录页和背景的图片地址。
- Try your best to not get detected!
