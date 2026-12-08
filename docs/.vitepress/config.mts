import { defineConfig } from "vitepress";

// https://vitepress.dev/reference/site-config
export default defineConfig({
  base: "/oh-my-pmmp/",
  title: "Oh My PMMP",
  description: "A powerful plugin manager for PocketMine-MP",
  locales: {
    root: {
      label: "English",
      lang: "en-US",
      themeConfig: {
        langMenuLabel: "Choose language",
        nav: [
          { text: "Home", link: "/" },
        ],
        sidebar: [
          {
            text: "Getting Started",
            items: [
              { text: "Installation", link: "/installation" },
            ],
          },
          {
            text: "Customization",
            items: [
              { text: "Configuration", link: "/configuration" },
            ],
          },
          {
            text: "Guide",
            items: [
              { text: "Commands", link: "/commands" },
            ],
          },
        ],
      },
    },
    vi: {
      label: "Tiếng Việt",
      lang: "vi-VN",
      title: "Oh My PMMP",
      description: "Trình quản lý plugin PocketMine-MP",
      themeConfig: {
        langMenuLabel: "Chọn ngôn ngữ",
        nav: [
          { text: "Trang chủ", link: "/vi/" },
        ],
        sidebar: [
          {
            text: "Bắt đầu",
            items: [
              { text: "Cài đặt", link: "/vi/installation" },
            ],
          },
          {
            text: "Tùy chỉnh",
            items: [
              { text: "Cấu hình", link: "/vi/configuration" },
            ],
          },
          {
            text: "Hướng dẫn",
            items: [
              { text: "Lệnh", link: "/vi/commands" },
            ],
          },
        ],
        docFooter: {
          prev: "Trang trước",
          next: "Trang tiếp theo",
        },
        outline: {
          label: "Trên trang này",
        },
        sidebarMenuLabel: "Danh mục",
        returnToTopLabel: "Lên đầu trang",
        darkModeSwitchLabel: "Giao diện",
        editLink: {
          pattern: "https://github.com/thebigcrafter/oh-my-pmmp/edit/main/docs/:path",
          text: "Đề xuất chỉnh sửa trang này",
        },
        lastUpdated: {
          text: "Cập nhật lần cuối",
        },
        footer: {
          message: "Phát hành theo giấy phép GPL-3.0.",
        },
        notFound: {
          title: "Không tìm thấy trang",
          quote: "Trang bạn đang tìm không tồn tại hoặc đã được chuyển đi.",
          linkLabel: "về trang chủ",
          linkText: "Về trang chủ",
          code: "404",
        },
      },
    },
  },
  themeConfig: {
    logo: "/icon.png",
    socialLinks: [
      {
        icon: "discord",
        link: "https://discord.gg/JgCuSFA8tJ",
      },
      { icon: "github", link: "https://github.com/thebigcrafter/oh-my-pmmp" },
    ],
    footer: {
      message: "Licensed under the GPL-3.0 License.",
      copyright: "Copyright © 2023 thebigcrafter",
    },
    
    editLink: {
      pattern: 'https://github.com/thebigcrafter/oh-my-pmmp/edit/main/docs/:path',
      text: 'Suggest changes to this page'
    }
  },
});

