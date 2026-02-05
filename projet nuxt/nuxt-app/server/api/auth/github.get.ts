export default defineOAuthGitHubEventHandler({
  async onSuccess(event, { user, tokens }) {
    await setUserSession(event, {
      user: {
        githubId: String(user.id),
        login: user.login,
        name: user.name,
        avatarUrl: user.avatar_url,
      },
      loggedInAt: Date.now(),
    });
    return sendRedirect(event, "/");
  },
  async onError(event, error) {
    console.error("GitHub OAuth error:", error);
    return sendRedirect(event, "/login-error");
  },
});